<?php
/**
 * Data Import/Export Portal
 * Allows users to export children and timeline data as JSON or CSV,
 * and import children/timeline records from CSV files.
 */

require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

require_once __DIR__ . '/classes/models/Child.php';
require_once __DIR__ . '/classes/models/Timeline.php';

$childModel = new Child($db);
$timelineModel = new Timeline($db);
$user_id = $current_user['id'];
$children = $childModel->getByFamilyId($user_id);

$selected_child_id = isset($_GET['child_id']) ? intval($_GET['child_id']) : ($children[0]['id'] ?? null);
$export = $_GET['export'] ?? null;
$format = strtolower($_GET['format'] ?? 'json');
$import_type = $_POST['import_type'] ?? null;
$results = [];

function sendCsv($filename, $rows, $headers) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $output = fopen('php://output', 'w');
    fputcsv($output, $headers);
    foreach ($rows as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}

function isCsvHeaderRow(array $row, array $expectedHeaders) {
    $rowString = strtolower(implode(',', $row));
    foreach ($expectedHeaders as $header) {
        if (strpos($rowString, strtolower($header)) !== false) {
            return true;
        }
    }
    return false;
}

if ($export && in_array($format, ['json', 'csv'], true)) {
    if ($export === 'children') {
        $rows = [];
        foreach ($children as $child) {
            $rows[] = [$child['id'], $child['name'], $child['birth_date'], $child['gender'], $child['photo_path']];
        }

        if ($format === 'csv') {
            sendCsv('children-export.csv', $rows, ['id', 'name', 'birth_date', 'gender', 'photo_path']);
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array_values($children), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        exit;
    }

    if ($export === 'timeline') {
        $events = [];

        if ($selected_child_id) {
            $child = $childModel->getById($selected_child_id);
            if (!$child || $child['family_id'] !== $user_id) {
                http_response_code(400);
                echo 'Invalid child selected.';
                exit;
            }
            $events = $timelineModel->getByChildId($selected_child_id, 1000, 0);
        } else {
            $events = $timelineModel->getByFamilyId($user_id);
        }

        if ($format === 'csv') {
            $rows = [];
            foreach ($events as $event) {
                $rows[] = [$event['child_id'], $event['title'], $event['event_type'], $event['description'], $event['media_path'], $event['event_date']];
            }
            sendCsv('timeline-export.csv', $rows, ['child_id', 'title', 'event_type', 'description', 'media_path', 'event_date']);
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($events, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $import_type) {
    if (!isset($_FILES['data_file']) || $_FILES['data_file']['error'] !== UPLOAD_ERR_OK) {
        $results[] = ['status' => 'error', 'message' => 'Failed to upload CSV file.'];
    } else {
        $file = $_FILES['data_file']['tmp_name'];
        $handle = fopen($file, 'r');
        if ($handle === false) {
            $results[] = ['status' => 'error', 'message' => 'Could not open uploaded file.'];
        } else {
            $row = 0;
            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                $row++;
                if (count($data) === 1 && trim($data[0]) === '') {
                    continue;
                }

                if ($row === 1) {
                    if ($import_type === 'children' && isCsvHeaderRow($data, ['name', 'birth_date', 'gender', 'photo_path'])) {
                        continue;
                    }
                    if ($import_type === 'timeline' && isCsvHeaderRow($data, ['child_id', 'title', 'event_type', 'event_date', 'description'])) {
                        continue;
                    }
                }

                if ($import_type === 'children') {
                    if (count($data) < 4) {
                        $results[] = ['status' => 'error', 'message' => "Row {$row}: expected 4 columns (name,birth_date,gender,photo_path)."];
                        continue;
                    }
                    [$name, $birth_date, $gender, $photo_path] = array_map('trim', array_slice($data, 0, 4));

                    if (empty($name) || empty($birth_date)) {
                        $results[] = ['status' => 'error', 'message' => "Row {$row}: missing required child name or birth date."];
                        continue;
                    }

                    $child_id = $childModel->create($user_id, $name, $birth_date, $gender ?: null, $photo_path ?: null);
                    if ($child_id) {
                        $results[] = ['status' => 'success', 'message' => "Row {$row}: child '{$name}' imported."];
                    } else {
                        $results[] = ['status' => 'error', 'message' => "Row {$row}: failed to import child '{$name}'."];
                    }
                } elseif ($import_type === 'timeline') {
                    if (count($data) < 5) {
                        $results[] = ['status' => 'error', 'message' => "Row {$row}: expected 5 columns (child_id,title,event_type,event_date,description)."];
                        continue;
                    }
                    [$child_id, $title, $event_type, $event_date, $description] = array_map('trim', array_slice($data, 0, 5));
                    $child_id = intval($child_id);

                    $child = $childModel->getById($child_id);
                    if (!$child || $child['family_id'] !== $user_id) {
                        $results[] = ['status' => 'error', 'message' => "Row {$row}: invalid child_id {$child_id}."];
                        continue;
                    }

                    if (!in_array($event_type, Timeline::EVENT_TYPES, true)) {
                        $results[] = ['status' => 'error', 'message' => "Row {$row}: invalid event type '{$event_type}'."];
                        continue;
                    }

                    $event_id = $timelineModel->create($child_id, $title, $event_type, $description ?: null, null, $event_date ?: null);
                    if ($event_id) {
                        $results[] = ['status' => 'success', 'message' => "Row {$row}: timeline event '{$title}' imported."];
                    } else {
                        $results[] = ['status' => 'error', 'message' => "Row {$row}: failed to import event '{$title}'."];
                    }
                }
            }
            fclose($handle);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Portal - BabyInfoWeb</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <section class="page-panel">
        <h2>Data Import / Export</h2>
        <p class="page-intro">Export your children and timeline data in JSON or CSV format, or import new records using CSV files.</p>

        <?php if (!empty($results)): ?>
            <div class="card">
                <h3>Import Results</h3>
                <ul>
                    <?php foreach ($results as $result): ?>
                        <li class="alert <?php echo $result['status'] === 'error' ? 'error' : 'success'; ?>">
                            <?php echo htmlspecialchars($result['message']); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card">
            <h3>Export Children</h3>
            <p>Download your current child records.</p>
            <div class="actions">
                <a class="button-link" href="data_portal.php?export=children&format=json" target="_blank">Export Children JSON</a>
                <a class="button-link" href="data_portal.php?export=children&format=csv" target="_blank">Export Children CSV</a>
            </div>
        </div>

        <div class="card">
            <h3>Export Timeline</h3>
            <form method="GET" class="form-group" style="max-width: 460px;">
                <input type="hidden" name="export" value="timeline">
                <label>Child</label>
                <select name="child_id">
                    <?php foreach ($children as $child): ?>
                        <option value="<?php echo intval($child['id']); ?>"<?php echo $child['id'] === $selected_child_id ? ' selected' : ''; ?>>
                            <?php echo htmlspecialchars($child['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="actions">
                    <button type="submit" class="button-link" style="margin-right: 8px;">Preview Timeline JSON</button>
                    <a id="timeline-csv-link" class="button-link" href="data_portal.php?export=timeline&format=csv&child_id=<?php echo intval($selected_child_id); ?>">Export Timeline CSV</a>
                </div>
            </form>
            <p>If no child is selected, all timeline events will be exported.</p>
        </div>

        <div class="card">
            <h3>Import Children CSV</h3>
            <p>CSV columns: <strong>name,birth_date,gender,photo_path</strong></p>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="import_type" value="children">
                <div class="form-group">
                    <label>Select CSV</label>
                    <input type="file" name="data_file" accept=".csv" required>
                </div>
                <button type="submit">Import Children</button>
            </form>
        </div>

        <div class="card">
            <h3>Import Timeline CSV</h3>
            <p>CSV columns: <strong>child_id,title,event_type,event_date,description</strong></p>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="import_type" value="timeline">
                <div class="form-group">
                    <label>Select CSV</label>
                    <input type="file" name="data_file" accept=".csv" required>
                </div>
                <button type="submit">Import Timeline</button>
            </form>
        </div>
    </section>

    <script>
        (function() {
            var select = document.querySelector('select[name="child_id"]');
            var csvLink = document.getElementById('timeline-csv-link');
            if (!select || !csvLink) {
                return;
            }
            select.addEventListener('change', function() {
                csvLink.href = 'data_portal.php?export=timeline&format=csv&child_id=' + encodeURIComponent(this.value);
            });
        })();
    </script>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
