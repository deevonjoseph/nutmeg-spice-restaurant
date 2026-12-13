<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** The role stored in the database for an owner of the restaurant. */
    public const ROLE_ADMIN = 'admin';

    /** The role stored in the database for a member of the waiting or kitchen staff. */
    public const ROLE_STAFF = 'staff';

    /** The role stored in the database for anyone who registered themselves. */
    public const ROLE_MEMBER = 'member';

    /**
     * Get the attributes that should be cast.
     *
     * The password is hashed on the way in, so a plain string can never be
     * written to the column by accident.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * True when this account is allowed to open the dashboard.
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * True when this account belongs to someone who works in the restaurant.
     *
     * The owner counts as staff: a shift on the floor should not need two
     * accounts. The reverse is not true — a staff account cannot open the
     * owner's dashboard.
     */
    public function isStaff(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_STAFF], true);
    }

    /**
     * True when the address is at the restaurant's own domain.
     *
     * Registration reads this to decide which role a new account gets, so a
     * colleague signing up with a work address lands on the service board.
     */
    public function hasCompanyEmail(): bool
    {
        return self::roleForEmail($this->email) === self::ROLE_STAFF;
    }

    /**
     * The role a new account should be given for an address.
     *
     * A blank domain in the environment disables the rule rather than
     * matching every address.
     */
    public static function roleForEmail(string $email): string
    {
        $domain = strtolower(trim((string) config('staff.domain')));

        if ($domain !== '' && str_ends_with(strtolower($email), '@'.$domain)) {
            return self::ROLE_STAFF;
        }

        return self::ROLE_MEMBER;
    }
}
