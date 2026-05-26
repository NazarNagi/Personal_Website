<?php
require_once __DIR__ . '/../../../bootstrap.php';

class UserSiteController
{
    private $projectRepository;
    private $certificationRepository;
    private $blogRepository;
    private $postRepository;
    private $courseRepository;
    private $lectureRepository;
    private $userRepository;
    private $mediaRepository;

    public function __construct(
        $projectRepository,
        $certificationRepository,
        $blogRepository,
        $postRepository,
        $courseRepository,
        $lectureRepository,
        $userRepository,
        $mediaRepository
    ) {
        $this->projectRepository = $projectRepository;
        $this->certificationRepository = $certificationRepository;
        $this->blogRepository = $blogRepository;
        $this->postRepository = $postRepository;
        $this->courseRepository = $courseRepository;
        $this->lectureRepository = $lectureRepository;
        $this->userRepository = $userRepository;
        $this->mediaRepository = $mediaRepository;
    }

    // Projects
    public function projectsIndex()
    {
        $limit = 20;
        $offset = 0;
        $projects = $this->projectRepository->findAllActive($limit, $offset);
        require_once __DIR__ . '/../../Views/guest/Projects/index.php';
    }

    public function projectShow($id)
    {
        $project = $this->projectRepository->findById($id);
        if (!$project || $project->getProjectStatus() != 1) {
            header("HTTP/1.0 404 Not Found");
            echo "Project not found or is not active.";
            exit;
        }
        
        $projectMedia = []; // Fetch related media if implemented
        
        require_once __DIR__ . '/../../Views/guest/Projects/show.php';
    }

    // Certifications
    public function certificationsIndex()
    {
        $limit = 50;
        $offset = 0;
        $certifications = $this->certificationRepository->findActiveByDate(date('Y-m-d'));
        require_once __DIR__ . '/../../Views/guest/Certifications/index.php';
    }

    public function certificationShow($id)
    {
        $certification = $this->certificationRepository->findById($id);
        if (!$certification || $certification->getCertificationStatus() != 1) {
            header("HTTP/1.0 404 Not Found");
            echo "Certification not found or is not active.";
            exit;
        }
        
        require_once __DIR__ . '/../../Views/guest/Certifications/show.php';
    }

    // Blogs
    public function blogsIndex()
    {
        $limit = 20;
        $offset = 0;
        // Let's list all blogs instead of posts
        // For backwards compatibility we can keep showing all published posts here if the user wanted a global feed
        // But if they have multiple blogs, we might want to list the Blogs themselves.
        // I will keep it listing all published posts for the main Blog page, or list the Blogs.
        // Let's list blogs!
        $blogs = $this->blogRepository->findByUser($this->userRepository->findActiveUsers(1,0)[0]->getUserId() ?? 1); // Assuming user 1
        require_once __DIR__ . '/../../Views/guest/Blog/index.php';
    }

    public function blogShow($id)
    {
        $blog = $this->blogRepository->findById($id);
        if (!$blog || $blog->getBlogStatus() != 1) {
            header("HTTP/1.0 404 Not Found");
            echo "Blog not found or is not active.";
            exit;
        }
        $posts = $this->postRepository->findByBlog($id, 20, 0); // Fetch published posts for this blog
        
        require_once __DIR__ . '/../../Views/guest/Blog/show.php';
    }

    public function postShow($id)
    {
        $post = $this->postRepository->findById($id);
        if (!$post || $post->getPublishState() !== 'published') {
            header("HTTP/1.0 404 Not Found");
            echo "Post not found or is not published.";
            exit;
        }
        $blog = $this->blogRepository->findById($post->getBlogId());

        require_once __DIR__ . '/../../Views/guest/Blog/Posts/show.php';
    }

    // Courses
    public function coursesIndex()
    {
        $limit = 20;
        $offset = 0;
        $courses = $this->courseRepository->findPublished($limit, $offset);
        require_once __DIR__ . '/../../Views/guest/Courses/index.php';
    }

    public function courseShow($id)
    {
        $course = $this->courseRepository->findById($id);
        if (!$course || $course->getStatus() !== 'published') {
            header("HTTP/1.0 404 Not Found");
            echo "Course not found or is not published.";
            exit;
        }
        $lectures = $this->lectureRepository->findByCourse($course->getCourseId());
        
        require_once __DIR__ . '/../../Views/guest/Courses/show.php';
    }

    public function lectureShow($id)
    {
        $lecture = $this->lectureRepository->findById($id);
        if (!$lecture || $lecture->getLectureStatus() != 1) {
            header("HTTP/1.0 404 Not Found");
            echo "Lecture not found or is not active.";
            exit;
        }
        $course = $this->courseRepository->findById($lecture->getCourseId());
        
        require_once __DIR__ . '/../../Views/guest/Courses/Lectures/show.php';
    }

    public function lecturesIndex()
    {
        $limit = 50;
        $offset = 0;
        $userId = $this->userRepository->findActiveUsers(1,0)[0]->getUserId() ?? 1; // Assuming user 1
        $lectures = $this->lectureRepository->findLecturesByUser($userId);
        require_once __DIR__ . '/../../Views/guest/Courses/Lectures/index.php';
    }
}
