<?php

namespace App\Services;

class NotificationTranslationService
{
    public static function title(string $title): string
    {
        return match ($title) {

            'Booking Confirmed' => 'تم تأكيد الحجز',

            'Booking Cancelled' => 'تم إلغاء الحجز',

            'Payment Successful' => 'تم الدفع بنجاح',

            'Review Approved' => 'تم قبول التقييم',

            'Review Rejected' => 'تم رفض التقييم',

            'Reward Earned' => 'تم اكتساب مكافأة',

            default => $title,
        };
    }


    public static function message(string $message): string
    {
        $translations = [

            'Your museum booking has been confirmed. Booking number: '
                => 'تم تأكيد حجز زيارتك للمتحف. رقم الحجز: ',

            'You have cancelled your booking: '
                => 'لقد قمت بإلغاء حجزك: ',

            'Your booking has been cancelled by the museum administration. Booking number: '
                => 'تم إلغاء حجزك بواسطة إدارة المتحف. رقم الحجز: ',

            'Your booking has been cancelled because the payment time expired. Booking number: '
                => 'تم إلغاء حجزك بسبب انتهاء مهلة الدفع. رقم الحجز: ',

            'Your museum review has been approved.'
                => 'تم قبول تقييمك للمتحف.',

            'Your museum review has been rejected.'
                => 'تم رفض تقييمك للمتحف.',

        ];

        foreach ($translations as $english => $arabic) {

            if (str_starts_with($message, $english)) {

                return $arabic . substr(
                    $message,
                    strlen($english)
                );
            }
        }


        // Payment Notification

        if (preg_match(
            '/^Your payment of (.+) JOD has been received successfully\.$/u',
            $message,
            $matches
        )) {

            return 'تم استلام دفعتك بقيمة '
                . $matches[1]
                . ' د.أ بنجاح.';
        }


        // Reward Notification

        if (preg_match(
            '/^(.+) has earned a new reward: (.+)$/u',
            $message,
            $matches
        )) {

            return 'حصل ' . $matches[1]
                . ' على مكافأة جديدة: '
                . self::rewardName($matches[2]);
        }

        return $message;
    }


    private static function rewardName(string $name): string
    {
        return match ($name) {

            'Little Explorer Badge' => 'شارة المستكشف الصغير',

            '5% Ticket Discount' => 'خصم 5% على التذاكر',

            'Science Hero Badge' => 'شارة بطل العلوم',

            '10% Ticket Discount' => 'خصم 10% على التذاكر',

            'Digital Achievement Certificate' => 'شهادة إنجاز رقمية',

            '20% Ticket Discount' => 'خصم 20% على التذاكر',

            'Museum Champion Badge' => 'شارة بطل المتحف',

            'Free Child Admission' => 'دخول مجاني للطفل',

            default => $name,
        };
    }
}