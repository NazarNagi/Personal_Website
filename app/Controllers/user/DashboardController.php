<?php

class DashboardController
{
    private $projectRepository;
    private $certificationRepository;
    private $blogRepository;
    private $postRepository;
    private $courseRepository;
    private $lectureRepository;
    private $mediaRepository;

    // Use repositories directly for data aggregation, or services if they exist.
    public function __construct($projectRepository, $certificationRepository, $blogRepository, $postRepository, $courseRepository, $lectureRepository, $mediaRepository)
    {
        $this->projectRepository = $projectRepository;
        $this->certificationRepository = $certificationRepository;
        $this->blogRepository = $blogRepository;
        $this->postRepository = $postRepository;
        $this->courseRepository = $courseRepository;
        $this->lectureRepository = $lectureRepository;
        $this->mediaRepository = $mediaRepository;
    }

    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header('Location: index.php?action=login&error=' . urlencode('Please login first.'));
            exit;
        }

        // Determine the current page, default to 'dashboard'
        $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
        
        $pageTitles = [
            'dashboard' => 'Dashboard Overview',
            'projects' => 'Projects Data Management',
            'certifications' => 'Certifications Management',
            'blogs' => 'Blogs & Posts',
            'courses' => 'Courses',
            'view_course' => 'Course Curriculum',
            'media' => 'Media Library'
        ];
        $title = isset($pageTitles[$page]) ? $pageTitles[$page] : 'Admin Dashboard';

        $projects = [];
        $certifications = [];
        $blogs = [];
        $posts = [];
        $courses = [];
        $lectures = [];
        $mediaList = [];

        try {
            if ($page === 'projects') {
                $projects = $this->projectRepository->findByUser($userId);
            } elseif ($page === 'certifications') {
                $certifications = $this->certificationRepository->findByUser($userId);
            } elseif ($page === 'blogs') {
                $blogs = $this->blogRepository->findByUser($userId);
                
                // For the dashboard, we might want to fetch all posts for the user's blogs
                // PostRepository->findDraftsByAuthor fetches drafts. We probably want ALL posts for the admin panel.
                // We will fetch posts for all their blogs and aggregate them, or perhaps just fetch them individually in the view.
                // PostRepository has findDraftsByAuthor, and findByBlog. It doesn't have a single method for ALL posts by user regardless of status.
                // For now, let's fetch posts for each blog.
                foreach ($blogs as $blog) {
                    $posts[$blog->getBlogId()] = $this->postRepository->findByBlog($blog->getBlogId(), 100, 0); // limiting to 100 per blog for now
                }
            } elseif ($page === 'courses') {
                $courses = $this->courseRepository->findAllByUser($userId);
                foreach ($courses as $course) {
                    $lectures[$course->getCourseId()] = $this->lectureRepository->findByCourse($course->getCourseId());
                }
            } elseif ($page === 'media') {
                $mediaList = $this->mediaRepository->findAllActive(100, 0); // Limit to 100 for now
            }
        } catch (Exception $e) {
            // Log error
            Logger::error('Error fetching dashboard data', ['error' => $e->getMessage()]);
        }

        // Render the view with the fetched data
        require_once __DIR__ . '/../../Views/user/OwnerView/index.php';
    }
}
