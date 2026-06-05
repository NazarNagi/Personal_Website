<?php

require_once __DIR__ . '/../../Models/ModelsRepository/CourseRepository.php';
require_once __DIR__ . '/../../Models/Course.php';
require_once __DIR__ . '/SanitizerService.php';

class CourseService
{
    private $courseRepository;
    private $mediaService;
    private $pivotRepository;

    public function __construct(
        CourseRepository $courseRepository,
        $mediaService = null,
        $pivotRepository = null
    ) {
        $this->courseRepository = $courseRepository;
        $this->mediaService = $mediaService;
        $this->pivotRepository = $pivotRepository;
    }

    public function getCoursesByUser($userId)
    {
        return $this->courseRepository->findAllByUser($userId);
    }

    public function getCourseById($courseId)
    {
        return $this->courseRepository->findById($courseId);
    }

    public function getOwnedCourse($courseId, $userId)
    {
        $course = $this->courseRepository->findById($courseId);
        if (!$course || $course->getUserId() !== (int)$userId) {
            throw new RuntimeException('Course not found or access denied.');
        }
        return $course;
    }

    public function createCourse(array $data, array $files, $userId)
    {
        $sanitized = $this->validateCourseData($data);

        $course = new Course(
            $userId,
            $sanitized['title'],
            $sanitized['description'] ?? null
        );

        if (isset($data['status'])) {
            $course->setStatus($data['status']);
        }

        $success = $this->courseRepository->createCourse($course);

        if (!$success) {
            throw new RuntimeException('Failed to create course.');
        }

        $this->handleCourseMediaUploads($course->getCourseId(), $files);

        return $course;
    }

    public function updateCourse($courseId, array $data, array $files, $userId)
    {
        $course = $this->getOwnedCourse((int)$courseId, (int)$userId);
        
        $sanitized = $this->validateCourseData(array_merge($data, ['course_id' => $courseId, 'user_id' => $userId]));

        $course->setTitle($sanitized['title']);
        if (isset($sanitized['description'])) {
            $course->setDescription($sanitized['description']);
        }

        if (isset($data['status'])) {
            $course->setStatus($data['status']);
        }

        $success = $this->courseRepository->updateCourse($courseId, $course);

        if (!$success) {
            throw new RuntimeException('Failed to update course.');
        }

        $this->handleCourseMediaUploads($courseId, $files);

        return $course;
    }

    public function disableCourse($courseId, $userId)
    {
        $this->getOwnedCourse((int)$courseId, (int)$userId);
        return $this->courseRepository->softDeleteCourse($courseId);
    }

    public function deleteCourse($courseId, $userId)
    {
        return $this->disableCourse($courseId, $userId);
    }

    private function handleCourseMediaUploads($courseId, array $files)
    {
        if ($this->mediaService && $this->pivotRepository) {
            if (!empty($files['course_cover']) && $files['course_cover']['error'] === UPLOAD_ERR_OK) {
                $existingMedia = $this->pivotRepository->listCourseMedia($courseId);
                foreach ($existingMedia as $m) {
                    if ($m->getMediaRole() === 'thumbnail') {
                        $this->pivotRepository->detachMediaFromCourse($courseId, $m->getMediaId());
                    }
                }

                $media = $this->mediaService->uploadMedia($files['course_cover']);
                if ($media) {
                    $this->pivotRepository->attachMediaToCourse($courseId, $media->getMediaId(), 1);
                }
            }
        }
    }

    private function validateCourseData(array $data)
    {
        $sanitized = [];

        if (empty($data['title'])) {
            throw new InvalidArgumentException('Course title is required.');
        }

        $sanitized['title'] = trim(strip_tags($data['title']));
        $sanitized['description'] = isset($data['description']) ? SanitizerService::cleanHtml($data['description']) : null;

        if (!empty($data['course_id'])) {
            $course = $this->courseRepository->findById((int)$data['course_id']);
            if ($course === null) {
                throw new RuntimeException('Course not found.');
            }
            if (!empty($data['user_id']) && $course->getUserId() !== (int)$data['user_id']) {
                throw new RuntimeException('Not authorized to modify this course.');
            }
            $sanitized['course_id'] = (int)$data['course_id'];
        }

        return $sanitized;
    }
}
