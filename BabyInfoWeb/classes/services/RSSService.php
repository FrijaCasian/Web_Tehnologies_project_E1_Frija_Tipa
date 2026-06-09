<?php
/**
 * RSS Feed Service
 * Generates RSS feeds for timeline events
 */

class RSSService {
    private $db;
    private $child_model;

    public function __construct($db) {
        $this->db = $db;
        $this->child_model = new Child($db);
    }

    /**
     * Generate RSS feed for a child
     * @param int $child_id Child ID
     * @param int $limit Number of items to include
     * @return string RSS XML
     */
    public function generateFeed($child_id, $limit = 20) {
        $child = $this->child_model->getById($child_id);
        if (!$child) {
            return null;
        }

        $timeline = new Timeline($this->db);
        $events = $timeline->getByChildId($child_id, $limit);

        $rss = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $rss .= '<rss version="2.0">' . "\n";
        $rss .= '<channel>' . "\n";
        $rss .= '<title>' . htmlspecialchars($child['name']) . ' - ' . APP_NAME . '</title>' . "\n";
        $rss .= '<link>' . APP_URL . '</link>' . "\n";
        $rss .= '<description>Timeline events for ' . htmlspecialchars($child['name']) . '</description>' . "\n";
        $rss .= '<language>en-us</language>' . "\n";
        $rss .= '<lastBuildDate>' . date('r') . '</lastBuildDate>' . "\n";

        foreach ($events as $event) {
            $rss .= '<item>' . "\n";
            $rss .= '<title>' . htmlspecialchars($event['title']) . '</title>' . "\n";
            $rss .= '<description>' . htmlspecialchars($event['description'] ?? '') . '</description>' . "\n";
            $rss .= '<pubDate>' . date('r', strtotime($event['event_date'])) . '</pubDate>' . "\n";
            $rss .= '<category>' . htmlspecialchars($event['event_type']) . '</category>' . "\n";
            $rss .= '</item>' . "\n";
        }

        $rss .= '</channel>' . "\n";
        $rss .= '</rss>';

        return $rss;
    }

    /**
     * Generate Atom feed for a child
     * @param int $child_id Child ID
     * @param int $limit Number of items to include
     * @return string Atom XML
     */
    public function generateAtomFeed($child_id, $limit = 20) {
        $child = $this->child_model->getById($child_id);
        if (!$child) {
            return null;
        }

        $timeline = new Timeline($this->db);
        $events = $timeline->getByChildId($child_id, $limit);

        $atom = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $atom .= '<feed xmlns="http://www.w3.org/2005/Atom">' . "\n";
        $atom .= '<title>' . htmlspecialchars($child['name']) . ' - ' . APP_NAME . '</title>' . "\n";
        $atom .= '<link href="' . APP_URL . '" rel="alternate" />' . "\n";
        $atom .= '<id>urn:uuid:' . md5(APP_URL . $child_id) . '</id>' . "\n";
        $atom .= '<updated>' . date('c') . '</updated>' . "\n";

        foreach ($events as $event) {
            $atom .= '<entry>' . "\n";
            $atom .= '<title>' . htmlspecialchars($event['title']) . '</title>' . "\n";
            $atom .= '<id>urn:uuid:' . md5($event['id']) . '</id>' . "\n";
            $atom .= '<updated>' . date('c', strtotime($event['event_date'])) . '</updated>' . "\n";
            $atom .= '<summary>' . htmlspecialchars($event['description'] ?? '') . '</summary>' . "\n";
            $atom .= '<category term="' . htmlspecialchars($event['event_type']) . '" />' . "\n";
            $atom .= '</entry>' . "\n";
        }

        $atom .= '</feed>';

        return $atom;
    }

    /**
     * Generate JSON feed
     * @param int $child_id Child ID
     * @param int $limit Number of items to include
     * @return string JSON
     */
    public function generateJsonFeed($child_id, $limit = 20) {
        $child = $this->child_model->getById($child_id);
        if (!$child) {
            return null;
        }

        $timeline = new Timeline($this->db);
        $events = $timeline->getByChildId($child_id, $limit);

        $feed = [
            'version' => 'https://jsonfeed.org/version/1.1',
            'title' => $child['name'] . ' - ' . APP_NAME,
            'home_page_url' => APP_URL,
            'feed_url' => APP_URL . '/feeds/json/' . $child_id,
            'items' => []
        ];

        foreach ($events as $event) {
            $feed['items'][] = [
                'id' => $event['id'],
                'title' => $event['title'],
                'content_html' => htmlspecialchars($event['description'] ?? ''),
                'date_published' => date('c', strtotime($event['event_date'])),
                'tags' => [$event['event_type']]
            ];
        }

        return json_encode($feed, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
}
?>
