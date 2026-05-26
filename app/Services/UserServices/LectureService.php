<?php

require_once __DIR__ . '/../../Models/ModelsRepository/LectureRepository.php';
require_once __DIR__ . '/../../Models/ModelsRepository/CourseRepository.php';
require_once __DIR__ . '/../../Models/Lecture.php';

class LectureService
{
    private $lectureRepository;
    private $courseRepository;

    public function __construct(LectureRepository $lectureRepository, CourseRepository $courseRepository)
    {
        $this->lectureRepository = $lectureRepository;
        $this->courseRepository = $courseRepository;
    }

    public function getLecturesByCourse($courseId)
    {
        return $this->lectureRepository->findByCourse($courseId);
    }

    public function getLectureById($lectureId)
    {
        return $this->lectureRepository->findById($lectureId);
    }

    public function getOwnedLecture($lectureId, $userId)
    {
        $lecture = $this->lectureRepository->findById($lectureId);
        if (!$lecture) {
            throw new RuntimeException('Lecture not found.');
        }

        $course = $this->courseRepository->findById($lecture->getCourseId());
        if (!$course || $course->getUserId() !== (int)$userId) {
            throw new RuntimeException('Access denied. You do not own the parent course.');
        }

        return $lecture;
    }

    public function createLecture(array $data, $userId)
    {
        $sanitized = $this->validateLectureData($data, $userId);

        $lecture = new Lecture(
            $sanitized['course_id'],
            $sanitized['title'],
            $sanitized['content'],
            $sanitized['order_index']
        );

        if (isset($data['lecture_status'])) {
            $lecture->setLectureStatus((int)$data['lecture_status']);
        }

        $success = $this->lectureRepository->createLecture($lecture);

        if (!$success) {
            throw new RuntimeException('Failed to create lecture.');
        }

        return $lecture;
    }

    public function updateLecture($lectureId, array $data, $userId)
    {
        $lecture = $this->getOwnedLecture((int)$lectureId, (int)$userId);
        
        $sanitized = $this->validateLectureData(array_merge($data, ['lecture_id' => $lectureId]), $userId);

        $lecture->setCourseId($sanitized['course_id']);
        $lecture->setTitle($sanitized['title']);
        $lecture->setOrderIndex($sanitized['order_index']);
        $lecture->setContent($sanitized['content']);

        if (isset($data['lecture_status'])) {
            $lecture->setLectureStatus((int)$data['lecture_status']);
        }

        $success = $this->lectureRepository->updateLecture($lectureId, $lecture);

        if (!$success) {
            throw new RuntimeException('Failed to update lecture.');
        }

        return $lecture;
    }



    public function deleteLecture($lectureId, $userId)
    {
        $this->getOwnedLecture((int)$lectureId, (int)$userId);
        return $this->lectureRepository->softDeleteLecture($lectureId);
    }

    private function validateLectureData(array $data, $userId)
    {
        $sanitized = [];

        if (empty($data['course_id'])) {
            throw new InvalidArgumentException('Course ID is required.');
        }

        $course = $this->courseRepository->findById((int)$data['course_id']);
        if (!$course || $course->getUserId() !== (int)$userId) {
            throw new RuntimeException('Invalid Course ID or access denied.');
        }
        $sanitized['course_id'] = (int)$data['course_id'];

        if (empty($data['title'])) {
            throw new InvalidArgumentException('Lecture title is required.');
        }
        $sanitized['title'] = trim(strip_tags($data['title']));

        $sanitized['content'] = isset($data['content']) ? trim($data['content']) : null;

        $sanitized['order_index'] = isset($data['order_index']) ? (int)$data['order_index'] : 0;

        return $sanitized;
    }
}
