<?php

namespace App\Http\Actions;

use Illuminate\Http\Request;
use NotificationChannels\Telegram\TelegramMessage;

class TelegramBotAction
{
    public function __invoke(Request $request)
    {
        $content = file_get_contents('php://input');
        $update = json_decode($content, true);
        if (isset($update['message'])) {
            $message = $update['message'];
            $chatId = $message['chat']['id']; // ID чата
            $text = $message['text']; // Текст сообщения

            // Обрабатываем команду /start
            if (strpos($text, '/start') === 0) {
                // Извлекаем параметр
                $parameter = trim(str_replace('/start', '', $text));

                // Формируем ссылку на Web App
                $webAppUrl = 'https://deen812.ru/index.php?param=' . urlencode($parameter);

                // Отправляем сообщение с кнопкой
                $response = 'Нажмите кнопку, чтобы открыть Web App:';
                $this->sendMessage($chatId, $response, $webAppUrl);
            } else {
                // Обрабатываем другие сообщения
                // $response = "Вы сказали: " . $text;
                // sendMessage($chatId, $response);
            }
        }
    }

    public function sendMessage($chatId, $text, $webAppUrl): void
    {

        $botToken = config('telegram.bot');
        $url = "https://api.telegram.org/bot$botToken/sendMessage";
        TelegramMessage::create()
            // Optional recipient user id.
            ->to(780162929)

            // Markdown supported.
            ->content('Hello there!')
            ->line('Your invoice has been *PAID*')
            // ->lineIf($notifiable->amount > 0, "Amount paid: {$notifiable->amount}")
            ->line('Thank you!')

            // (Optional) Blade template for the content.
            // ->view('notification', ['url' => $url])

            // (Optional) Inline Buttons
            ->button('View Invoice', $url)
            ->button('Download Invoice', $url);

        // (Optional) Conditional notification.
        // Only send if amount is greater than 0. Otherwise, don't send.
        // ->sendWhen($notifiable->amount > 0)

        // (Optional) Inline Button with Web App
        // ->buttonWithWebApp('Open Web App', $url)

        // (Optional) Inline Button with callback. You can handle callback in your bot instance
        // ->buttonWithCallback('Confirm', 'confirm_invoice ' . $this->invoice->id)
    }

    public function sendMessageWithButton($chatId, $text, $webAppUrl): void
    {
        $botToken = config('telegram.bot');
        $url = "https://api.telegram.org/bot$botToken/sendMessage";

        // Данные для отправки
        $data = [
            'chat_id' => $chatId,
            'text' => $text,
            'reply_markup' => json_encode(
                [
                    'inline_keyboard' => [
                        [
                            [
                                'text' => 'Открыть Web App',
                                'web_app' => ['url' => $webAppUrl],
                            ],
                        ],
                    ],
                ]
            ),
        ];

        // Используем cURL для отправки запроса
        $options = [
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_RETURNTRANSFER => true,
        ];

        $ch = curl_init();
        curl_setopt_array($ch, $options);
        curl_exec($ch);
        curl_close($ch);
    }
}
