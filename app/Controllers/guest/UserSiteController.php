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
    private $pivotRepository;

    public function __construct(
        $projectRepository,
        $certificationRepository,
        $blogRepository,
        $postRepository,
        $courseRepository,
        $lectureRepository,
        $userRepository,
        $mediaRepository,
        $pivotRepository = null
    ) {
        $this->projectRepository = $projectRepository;
        $this->certificationRepository = $certificationRepository;
        $this->blogRepository = $blogRepository;
        $this->postRepository = $postRepository;
        $this->courseRepository = $courseRepository;
        $this->lectureRepository = $lectureRepository;
        $this->userRepository = $userRepository;
        $this->mediaRepository = $mediaRepository;
        $this->pivotRepository = $pivotRepository;
    }

    public function projectsIndex($userId)
    {
        $limit = 20;
        $offset = 0;
        $projects = $this->projectRepository->findAllActive($limit, $offset, $userId);

        $projectCovers = [];
        if ($this->pivotRepository && $this->mediaRepository) {
            foreach ($projects as $project) {
                $pivots = $this->pivotRepository->listProjectMedia($project->getProjectId());
                foreach ($pivots as $pivot) {
                    if ($pivot->getMediaRole() === 'main_cover') {
                        $media = $this->mediaRepository->findById($pivot->getMediaId());
                        if ($media) {
                            $projectCovers[$project->getProjectId()] = $media;
                        }
                        break;
                    }
                }
            }
        }

        require_once __DIR__ . '/../../Views/guest/Projects/index.php';
    }

    public function projectShow($id)
    {
        $project = $this->projectRepository->findById($id);
        if (!$project || $project->getProjectStatus() != 1) {
            header("HTTP/1.0 404 Not Found");
            require_once __DIR__ . '/../../Views/systemErrors/commingSoon.php';
            exit;
        }

        $user = $this->userRepository->findUserById($project->getUserId());
        $portfolioUsername = $user ? $user->getUsername() : '';
        $projectCover = null;
        $projectGallery = [];
        if ($this->pivotRepository && $this->mediaRepository) {
            $pivots = $this->pivotRepository->listProjectMedia($id);
            foreach ($pivots as $pivot) {
                $media = $this->mediaRepository->findById($pivot->getMediaId());
                if ($media) {
                    if ($pivot->getMediaRole() === 'main_cover') {
                        $projectCover = $media;
                    } elseif ($pivot->getMediaRole() === 'gallery') {
                        $projectGallery[] = $media;
                    }
                }
            }
        }

        require_once __DIR__ . '/../../Views/guest/Projects/show.php';
    }

    // Certifications
    public function certificationsIndex($userId)
    {
        $limit = 50;
        $offset = 0;
        $certifications = $this->certificationRepository->findActiveByUser($userId);
        require_once __DIR__ . '/../../Views/guest/Certifications/index.php';
    }

    public function certificationShow($id)
    {
        $certification = $this->certificationRepository->findById($id);
        if (!$certification || $certification->getCertificationStatus() != 1) {
            header("HTTP/1.0 404 Not Found");
            require_once __DIR__ . '/../../Views/systemErrors/commingSoon.php';
            exit;
        }

        $user = $this->userRepository->findUserById($certification->getUserId());
        $portfolioUsername = $user ? $user->getUsername() : '';

        $certificateMedia = null;
        if ($this->pivotRepository && $this->mediaRepository) {
            $pivots = $this->pivotRepository->listCertificationMedia($id);
            foreach ($pivots as $pivot) {
                $media = $this->mediaRepository->findById($pivot->getMediaId());
                if ($media) {
                    $certificateMedia = $media;
                    break;
                }
            }
        }

        require_once __DIR__ . '/../../Views/guest/Certifications/show.php';
    }

    // Blogs
    public function blogsIndex($userId)
    {
        $limit = 20;
        $offset = 0;
        $blogs = $this->blogRepository->findPublishedByUser($userId);
        require_once __DIR__ . '/../../Views/guest/Blog/index.php';
    }

    public function blogShow($id)
    {
        $blog = $this->blogRepository->findById($id);
        if (!$blog || $blog->getBlogStatus() != 1) {
            header("HTTP/1.0 404 Not Found");
            require_once __DIR__ . '/../../Views/systemErrors/commingSoon.php';
            exit;
        }

        $user = $this->userRepository->findUserById($blog->getUserId());
        $posts = $this->postRepository->findPublishedByBlogId($id, 20, 0); // Fetch published posts for this blog

        $blogCovers = [];
        if ($this->pivotRepository && $this->mediaRepository) {
            $pivots = $this->pivotRepository->listBlogMedia($id);
            foreach ($pivots as $pivot) {
                if ($pivot->getMediaRole() === 'blog_cover') {
                    $media = $this->mediaRepository->findById($pivot->getMediaId());
                    if ($media) {
                        $blogCovers[] = $media;
                    }
                }
            }
        }

        require_once __DIR__ . '/../../Views/guest/Blog/show.php';
    }

    public function postShow($id)
    {
        $post = $this->postRepository->findById($id);
        if (!$post || $post->getPublishState() !== 'published') {
            header("HTTP/1.0 404 Not Found");
            require_once __DIR__ . '/../../Views/systemErrors/commingSoon.php';
            exit;
        }
        $blog = $this->blogRepository->findById($post->getBlogId());
        $user = $this->userRepository->findUserById($blog->getUserId());

        $featuredMedia = null;
        $inlineImages = [];
        $mentionedProjects = [];
        if ($this->pivotRepository && $this->mediaRepository) {
            $pivots = $this->pivotRepository->listPostMedia($id);
            foreach ($pivots as $pivot) {
                $media = $this->mediaRepository->findById($pivot->getMediaId());
                if ($media) {
                    if ($pivot->getMediaRole() === 'featured_image') {
                        $featuredMedia = $media;
                    } else {
                        $inlineImages[] = $media;
                    }
                }
            }
            
            $mentions = $this->pivotRepository->listMentionedProjects($id);
            foreach ($mentions as $m) {
                $project = $this->projectRepository->findById($m->getProjectId());
                if ($project) {
                    $mentionedProjects[] = $project;
                }
            }
        }

        require_once __DIR__ . '/../../Views/guest/Blog/Posts/show.php';
    }

    // Courses
    public function coursesIndex($userId)
    {
        $limit = 20;
        $offset = 0;
        $courses = $this->courseRepository->findPublished($limit, $offset, $userId);

        $lectureCounts = [];
        if ($this->lectureRepository) {
            foreach ($courses as $course) {
                $lectures = $this->lectureRepository->findByCourse($course->getCourseId());
                $lectureCounts[$course->getCourseId()] = count($lectures);
            }
        }

        $courseCovers = [];
        if ($this->pivotRepository && $this->mediaRepository) {
            foreach ($courses as $course) {
                $pivots = $this->pivotRepository->listCourseMedia($course->getCourseId());
                foreach ($pivots as $pivot) {
                    if ($pivot->getMediaRole() === 'thumbnail') {
                        $media = $this->mediaRepository->findById($pivot->getMediaId());
                        if ($media) {
                            $courseCovers[$course->getCourseId()] = $media;
                        }
                        break;
                    }
                }
            }
        }

        require_once __DIR__ . '/../../Views/guest/Courses/index.php';
    }

    public function courseShow($id)
    {
        $course = $this->courseRepository->findById($id);
        if (!$course || $course->getStatus() !== 'published') {
            header("HTTP/1.0 404 Not Found");
            require_once __DIR__ . '/../../Views/systemErrors/commingSoon.php';
            exit;
        }

        $user = $this->userRepository->findUserById($course->getUserId());
        $portfolioUsername = $user ? $user->getUsername() : '';
        $lectures = $this->lectureRepository->findByCourse($course->getCourseId());

        $courseCover = null;
        if ($this->pivotRepository && $this->mediaRepository) {
            $pivots = $this->pivotRepository->listCourseMedia($id);
            foreach ($pivots as $pivot) {
                if ($pivot->getMediaRole() === 'thumbnail') {
                    $media = $this->mediaRepository->findById($pivot->getMediaId());
                    if ($media) {
                        $courseCover = $media;
                        break;
                    }
                }
            }
        }

        require_once __DIR__ . '/../../Views/guest/Courses/show.php';
    }

    public function lectureShow($id)
    {
        $lecture = $this->lectureRepository->findById($id);
        if (!$lecture || $lecture->getLectureStatus() != 1) {
            header("HTTP/1.0 404 Not Found");
            require_once __DIR__ . '/../../Views/systemErrors/commingSoon.php';
            exit;
        }
        $course = $this->courseRepository->findById($lecture->getCourseId());
        $user = $this->userRepository->findUserById($course->getUserId());
        $portfolioUsername = $user ? $user->getUsername() : '';

        $lectureVideo = null;
        $lectureFiles = [];
        if ($this->pivotRepository && $this->mediaRepository) {
            $pivots = $this->pivotRepository->listLectureMedia($id);
            foreach ($pivots as $pivot) {
                $media = $this->mediaRepository->findById($pivot->getMediaId());
                if ($media) {
                    if ($pivot->getMediaRole() === 'lecture_video') {
                        $lectureVideo = $media;
                    } elseif ($pivot->getMediaRole() === 'lecture_file') {
                        $lectureFiles[] = $media;
                    }
                }
            }
        }

        require_once __DIR__ . '/../../Views/guest/Courses/Lectures/show.php';
    }

    public function lecturesIndex($userId)
    {
        $limit = 50;
        $offset = 0;
        $lectures = $this->lectureRepository->findLecturesByUser($userId);
        require_once __DIR__ . '/../../Views/guest/Courses/Lectures/index.php';
    }
}
