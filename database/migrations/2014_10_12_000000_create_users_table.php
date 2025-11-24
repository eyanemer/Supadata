<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('photo')->nullable();
            $table->string('ProfilePicture')->nullable();
            $table->string('CompanyName')->nullable();
            $table->string('CoverPhoto')->nullable();
            $table->string('CompanyLogo')->nullable();
            $table->string('Departement')->nullable();
            $table->string('URLCompany')->nullable();
            $table->string('Address')->nullable();
            $table->string('JobTitle')->nullable();
            $table->string('Phone')->nullable();
            $table->string("Color")->nullable();
            $table->string("police")->nullable();
            $table->string("FacebookLink")->nullable();
            $table->string("InstagramLink")->nullable();
            $table->string("YoutubeLink")->nullable();
            $table->string("SnapchatLink")->nullable();
            $table->string("TikTokLink")->nullable();
            $table->string("XLink")->nullable();
            $table->string("LinkedInLink")->nullable();
            $table->string("SkypeLink")->nullable();
            $table->string("DiscordLink")->nullable();
            $table->string("TelegramLink")->nullable();
            $table->string("TwitchLink")->nullable();
            $table->string("YelpLink")->nullable();
            $table->string("GithubLink")->nullable();
            $table->string("GitlabLink")->nullable();
            $table->string("team_id")->nullable();


            $table->enum('role',['ambassadors','admins','teams','companies','employee']);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
