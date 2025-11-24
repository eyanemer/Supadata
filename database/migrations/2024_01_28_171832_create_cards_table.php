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
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->string("ProfilePicture");
            $table->string("CompanyLogo");
            $table->string("CoverPhoto");
            $table->string("JobTitle");
            $table->string("Departement");
            $table->string("CompanyName");
            $table->string("Phone");
            $table->string("URLCompany");
            $table->string("Mail")->unique;
            $table->string("Address");
            $table->string("password");
            $table->string("Color");
            $table->string("police");
            $table->string("FBLink");
            $table->string("InstagramLink");
            $table->string("XLink");
            $table->string("LinkedInLink");
            $table->string("GithubLink");
            $table->string("GitlabLink");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
