<?php

namespace Models;

use Illuminate\Database\Eloquent\Model;

class ChatbotChat extends Model
{
    protected $table = 'chatbotchats';
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'message',
        'response',
        'createdAt'
    ];

    /**
     * Get the user who owns this chat.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'ID');
    }

    /**
     * Get chat history for a user.
     * Returns message and response pairs.
     */
    public static function getChatHistory($userId)
    {
        try {
            $chat = self::where('user_id', $userId)->first();
            
            if (!$chat) {
                return [
                    'success' => false,
                    'message' => 'No chat history found',
                    'data' => null
                ];
            }

            return [
                'success' => true,
                'message' => 'Chat history retrieved',
                'data' => [
                    'user_id' => $chat->user_id,
                    'message' => $chat->message,
                    'response' => $chat->response,
                    'createdAt' => $chat->createdAt
                ]
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error retrieving chat history: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }

    /**
     * Save or update chat for a user.
     * Stores the latest message and AI response.
     */
    public static function saveChatMessage($userId, $message, $response)
    {
        try {
            $chat = self::updateOrCreate(
                ['user_id' => $userId],
                [
                    'message' => $message,
                    'response' => $response,
                    'createdAt' => date('Y-m-d H:i:s')
                ]
            );

            return [
                'success' => true,
                'message' => 'Chat saved successfully',
                'data' => [
                    'user_id' => $chat->user_id,
                    'createdAt' => $chat->createdAt
                ]
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error saving chat: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }

    /**
     * Delete chat history for a user (optional utility).
     */
    public static function deleteChatHistory($userId)
    {
        try {
            self::where('user_id', $userId)->delete();

            return [
                'success' => true,
                'message' => 'Chat history deleted'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error deleting chat history: ' . $e->getMessage()
            ];
        }
    }
}
