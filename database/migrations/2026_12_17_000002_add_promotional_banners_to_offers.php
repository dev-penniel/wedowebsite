<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->boolean('promo_banner_enabled')->default(false)->after('supporting_image_alt')->index();
            $table->string('promo_banner_desktop')->nullable()->after('promo_banner_enabled');
            $table->string('promo_banner_desktop_alt')->nullable()->after('promo_banner_desktop');
            $table->string('promo_banner_mobile')->nullable()->after('promo_banner_desktop_alt');
            $table->string('promo_banner_mobile_alt')->nullable()->after('promo_banner_mobile');
        });
    }

    public function down(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->dropColumn([
                'promo_banner_enabled',
                'promo_banner_desktop',
                'promo_banner_desktop_alt',
                'promo_banner_mobile',
                'promo_banner_mobile_alt',
            ]);
        });
    }
};
