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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string("ProfilePicture");
            $table->string("CompanyLogo");
            $table->string("CoverPhoto");
            $table->string("JobTitle");
            $table->string("Departement");
            $table->string("CompanyName");
            $table->string("Phone");
            $table->string("URLCompany");
            $table->string("email")->unique();
            $table->string("Address");
            $table->string("password");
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
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
