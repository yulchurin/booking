<?php

namespace App\Models;

use App\Casts\Phone;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use App\Contracts\MustVerifyEmail;
use Brick\PhoneNumber\PhoneNumber;
use Illuminate\Support\Collection;
use App\Models\Traits\EmailVerification;
use Illuminate\Notifications\Notifiable;
use App\Models\Traits\MobileVerification;
use Clickbar\Magellan\Data\Geometries\Point;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property-read int $id
 * @property string $name
 * @property string|null $nickname
 * @property PhoneNumber|null $phone
 * @property string|null $email
 * @property string|null $password
 * @property bool $agreement_accepted
 * @property bool $opt_in
 * @property string|null $telegram_id
 * @property string|null $tg_first_name
 * @property string|null $tg_added_to_attachment_menu
 * @property string|null $tg_allows_write_to_pm
 * @property string|null $tg_is_bot
 * @property string|null $tg_is_premium
 * @property string|null $tg_language_code
 * @property string|null $tg_last_name
 * @property string|null $tg_photo_url
 * @property string|null $tg_username
 * @property int|null $city_id
 * @property string|null $timezone
 * @property CarbonInterface|null $email_verified_at
 * @property CarbonInterface|null $phone_verified_at
 * @property null|Collection<User> $followers
 * @property null|Collection<User> $followings
 * @property null|City $city
 * @property Point|null $location
 * @property null|Collection<Service> $services
 * @property null|Collection<Schedule> $schedules
 * @property null|Collection<Appointment> $appointmentsAsVendor
 * @property null|Collection<Appointment> $appointmentsAsClient
 * @property null|Collection<Verification> $verifications
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property CarbonImmutable|null $deleted_at
 * @property string $secret
 * @property string $hash
 * @property null|string $link
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use EmailVerification;
    use MobileVerification;
    use Notifiable;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'nickname',
        'phone',
        'email',
        'password',

        'secret',
        'hash',
        'link',

        'timezone',
        'location',
    ];

    protected $hidden = [
        'secret',
        'password',
        'remember_token',
        'telegram_id',
        'tg_first_name',
        'tg_added_to_attachment_menu',
        'tg_allows_write_to_pm',
        'tg_is_bot',
        'tg_is_premium',
        'tg_language_code',
        'tg_last_name',
        'tg_username',
        'city_id',
        'timezone',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'immutable_datetime',
            'phone_verified_at' => 'immutable_datetime',
            'password' => 'hashed',
            'location' => Point::class,
            'phone' => Phone::class,
        ];
    }

    // Отношение для подписок (те, на кого подписан текущий пользователь)
    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'subscriptions', 'following_id', 'follower_id');
    }

    public function followings(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'subscriptions', 'follower_id', 'following_id');
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function appointmentsAsVendor(): HasMany
    {
        return $this->hasMany(Appointment::class, 'vendor_id');
    }

    public function appointmentsAsClient(): HasMany
    {
        return $this->hasMany(Appointment::class, 'client_id');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function appointments(): HasMany
    {
        return $this->appointmentsAsVendor();
    }

    public function bookings(): HasMany
    {
        return $this->appointmentsAsClient();
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(Verification::class);
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }
}
