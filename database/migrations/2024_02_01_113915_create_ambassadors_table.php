<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAmbassadorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ambassadors', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('ProfilePicture')->nullable();
            $table->string('CompanyName')->nullable();
            $table->string('CoverPhoto')->nullable();
            $table->string('CompanyLogo')->nullable();
            $table->string('Address')->nullable();
            $table->string('Phone')->nullable();
            $table->string("Color")->nullable();
            $table->string("police")->nullable();
            $table->string("FacebookLink")->nullable();
            $table->string("InstagramLink")->nullable();
            $table->string("XLink")->nullable();
            $table->string("TelegramLink")->nullable();
            $table->string("LinkedInLink")->nullable();
            $table->string("GithubLink")->nullable();
            $table->string("GitlabLink")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ambassadors');
    }
}
