<?php

/**
 * Advanced Security - PHP Register/Login System
 *
 * @author Milos Stojanovic
 * @link   http://mstojanovic.net
 */

class ASComment
{
    /**
     * @var ASDatabase
     */
    private $db = null;

    /**
     * @var ASUser
     */
    private $users;

    /**
     * @var \ASValidator
     */
    private $validator;

    /**
     * Class constructor
     *
     * @param ASDatabase $db
     * @param ASUser $users
     */
    public function __construct(ASDatabase $db, ASUser $users, ASValidator $validator)
    {
        $this->db = $db;
        $this->users = $users;
        $this->validator = $validator;
    }

        public function insertComment3(int $userId, string $comment): void
    {
        if ($this->validator->isEmpty($comment)) {
            ASResponse::validationError(['comment' => trans('field_required')]);
        }

        $userInfo = $this->users->getInfo($userId);
        $datetime = date("Y-m-d H:i:s");

        $this->db->insert("as_comments", [
            "posted_by" => $userId,
            "posted_by_name" => $userInfo['username'],
            "comment" => strip_tags($comment),
            "post_time" => $datetime
        ]);

        respond([
            "user" => $userInfo['username'],
            "comment" => stripslashes(strip_tags($comment)),
            "postTime" => $datetime
        ]);
    }

    /**
     * Inserts comment into database.
     *
     * @param int $userId The ID of user who is posting the comment.
     * @param string $comment Comment text.
     */
    public function insertComment(int $userId, array $info): void
    {
        if ($this->validator->isEmpty($info['comment'])) {
            ASResponse::validationError(['comment' => trans('field_required')]);
        }

        $userInfo = $this->users->getInfo($userId);
        $datetime = date("Y-m-d H:i:s");

        $this->db->insert("as_comments", [
            "posted_by" => $userId,
            "posted_by_name" => $userInfo['username'],
            "comment" => $info['comment'],
            "student_user_id" => $info['student_user_id'],
            "part_size" => $info['part_size'],
            "memorization_type" => $info['memorization_type'],
            "mistakes_count" => $info['mistakes_count'],
            "fluency_rating" => $info['fluency_rating'],
            "overall_rating" => $info['overall_rating'],
            "post_time" => $datetime
        ]);

        respond([
            "user" => $userInfo['username'],
            "postTime" => $datetime
        ]);
    }

    /**
     * Return all comments left by a user.
     *
     * @param int $userId The ID of the user.
     * @return array Array of all user's comments.
     */
    public function getUserComments(int $userId): array
    {
        return $this->db->select(
            "SELECT * FROM `as_comments` WHERE `posted_by` = :id",
            ["id" => $userId]
        );
    }

    /**
     * Return last $limit (default 7) comments from database.
     *
     * @param int $limit Required number of comments.
     * @return array Array of comments.
     */
    public function getCommentsStudents(int $limit = 50): array
    {
        return $this->db->select("
			SELECT 
			as_comments.*, 
			as_user_details.*
			FROM `as_comments`
			INNER JOIN `as_user_details` 
			ON as_comments.student_user_id = as_user_details.user_id
			ORDER BY as_comments.post_time DESC 
		LIMIT $limit;

							");
    }
    public function getCommentsStudentsByStudent(int $limit = 50): array
    {
	$userId = ASSession::get('user_id');
        return $this->db->select("
			SELECT 
			as_comments.*, 
			as_user_details.*
			FROM `as_comments`
			INNER JOIN `as_user_details` 
			ON as_comments.posted_by = as_user_details.user_id
			ORDER BY as_comments.post_time DESC 
			where  as_comments.student_user_id = $userId
		LIMIT $limit;

							");
    }
}
