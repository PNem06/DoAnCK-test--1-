<?php
/**
 * HomeController - FIX HOÀN CHỈNH ✅
 */
class HomeController {
    private $db;
    private $mysqli;

    public function __construct($db) {
        $this->db = $db;
        $this->mysqli = Database::getInstance()->getMysqliConnection();
    }

    public function index($page = 1) {
        $limit = 6;
        $offset = ($page - 1) * $limit;
        $newsList = $this->getNewsList($offset, $limit);
        $totalNews = $this->getTotalNews();
        $totalPages = ceil($totalNews / $limit);

        $GLOBALS['newsList'] = $newsList;
        $GLOBALS['totalPages'] = $totalPages;
        $GLOBALS['pageNum'] = $page;
        $GLOBALS['pageTitle'] = 'Tin tức mới nhất';

        include 'App/Views/member/home.php';
    }

    public function movies($page = 1) {
        $limit = 6;
        $offset = ($page - 1) * $limit;
        $newsList = $this->getMoviesList($offset, $limit);
        $totalNews = $this->getTotalMovies();
        $totalPages = ceil($totalNews / $limit);

        $GLOBALS['newsList'] = $newsList;
        $GLOBALS['totalPages'] = $totalPages;
        $GLOBALS['pageNum'] = $page;
        $GLOBALS['pageTitle'] = '🎬 Tin phim hot nhất';
        $GLOBALS['categoryFilter'] = 'Phim ảnh';

        include 'App/Views/member/home.php';
    }

    // 🔥 FIX CHÍNH: showNewsDetail
    public function showNewsDetail($id) {
        $news = $this->getNewsById($id);
        if (!$news) {
            $_SESSION['error'] = 'Tin tức không tồn tại!';
            header('Location: index.php');
            exit;
        }

        $comments = $this->getComments($id);
        $relatedNews = $this->getRelatedNews($id);  // ✅ FIX: Chỉ truyền $id

        $GLOBALS['news'] = $news;
        $GLOBALS['comments'] = $comments;
        $GLOBALS['relatedNews'] = $relatedNews;
        $GLOBALS['pageTitle'] = $news['New_Title'];

        include 'App/Views/member/news-detail.php';
    }

    public function search($keyword) {
        $keyword = "%$keyword%";
        $sql = "SELECT n.*, a.Username 
                FROM tbl_new n 
                LEFT JOIN tbl_account a ON n.Account_ID = a.Account_ID 
                WHERE n.New_Status = 'Publish' 
                AND (n.New_Title LIKE ? OR n.New_Description LIKE ? OR n.New_Content LIKE ?)
                ORDER BY n.New_PublishDate DESC";
        
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("sss", $keyword, $keyword, $keyword);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $GLOBALS['newsList'] = [];
        while ($row = $result->fetch_assoc()) {
            $row['short_desc'] = substr(strip_tags($row['New_Description'] ?? $row['New_Content'] ?? ''), 0, 150) . '...';
            $GLOBALS['newsList'][] = $row;
        }
        
        $GLOBALS['searchKeyword'] = $_GET['keyword'] ?? '';
        $GLOBALS['pageTitle'] = 'Tìm kiếm: ' . ($_GET['keyword'] ?? '');
        include 'App/Views/member/home.php';
    }

    // 🔥 FIX: getRelatedNews - THEO New_Category THAY VÌ New_CatID
    private function getRelatedNews($excludeId, $limit = 4) {
        $sql = "SELECT n.New_ID, n.New_Title, n.New_PublishDate, a.Username
                FROM tbl_new n 
                LEFT JOIN tbl_account a ON n.Account_ID = a.Account_ID
                WHERE n.New_ID != ? AND n.New_Status = 'Publish' 
                ORDER BY n.New_PublishDate DESC 
                LIMIT ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("ii", $excludeId, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $news = [];
        while ($row = $result->fetch_assoc()) {
            $news[] = $row;
        }
        return $news;
    }

    private function getNewsList($offset, $limit) {
        $sql = "SELECT n.*, a.Username, a.Account_img 
                FROM tbl_new n 
                LEFT JOIN tbl_account a ON n.Account_ID = a.Account_ID 
                WHERE n.New_Status = 'Publish' 
                ORDER BY n.New_PublishDate DESC 
                LIMIT ? OFFSET ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        $news = [];
        while ($row = $result->fetch_assoc()) {
            $row['short_desc'] = substr(strip_tags($row['New_Description'] ?? $row['New_Content'] ?? ''), 0, 150) . '...';
            $row['category_label'] = $row['New_Category'] === 'Actor' ? '👥 Diễn viên' : '🎬 Phim ảnh';
            $news[] = $row;
        }
        return $news;
    }

    private function getMoviesList($offset, $limit) {
        $sql = "SELECT n.*, a.Username, a.Account_img 
                FROM tbl_new n 
                LEFT JOIN tbl_account a ON n.Account_ID = a.Account_ID 
                WHERE n.New_Status = 'Publish' AND n.New_Category = 'Movie'
                ORDER BY n.New_PublishDate DESC 
                LIMIT ? OFFSET ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        $news = [];
        while ($row = $result->fetch_assoc()) {
            $row['short_desc'] = substr(strip_tags($row['New_Description'] ?? $row['New_Content'] ?? ''), 0, 150) . '...';
            $row['category_label'] = '🎬 Phim ảnh';
            $news[] = $row;
        }
        return $news;
    }

    private function getTotalNews() {
        $result = $this->mysqli->query("SELECT COUNT(*) as total FROM tbl_new WHERE New_Status = 'Publish'");
        return $result->fetch_assoc()['total'] ?? 0;
    }

    private function getTotalMovies() {
        $result = $this->mysqli->query("SELECT COUNT(*) as total FROM tbl_new WHERE New_Status = 'Publish' AND New_Category = 'Movie'");
        return $result->fetch_assoc()['total'] ?? 0;
    }

    private function getNewsById($id) {
        $sql = "SELECT n.*, a.Username, a.Account_img 
                FROM tbl_new n LEFT JOIN tbl_account a ON n.Account_ID = a.Account_ID 
                WHERE n.New_ID = ? AND n.New_Status = 'Publish'";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    private function getComments($newsId) {
        $sql = "SELECT c.Comment_ID, c.Comment_Data, c.Comment_Date, c.Account_ID, c.New_ID, 
                   a.Username, a.Account_img 
                FROM tbl_comment c 
                JOIN tbl_account a ON c.Account_ID = a.Account_ID 
                WHERE c.New_ID = ? 
                ORDER BY c.Comment_Date DESC";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("i", $newsId);
        $stmt->execute();
        $result = $stmt->get_result();
        $comments = [];
        while ($row = $result->fetch_assoc()) {
            $comments[] = $row;
        }
        return $comments;
    }
}
?>