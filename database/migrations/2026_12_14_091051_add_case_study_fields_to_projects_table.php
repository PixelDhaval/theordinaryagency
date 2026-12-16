<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Structured case-study fields for the portfolio overview: context (industry, location, timeline, live URL),
 * the challenge / approach / outcome narrative, measurable results, scope and a client testimonial.
 * All nullable, so existing projects keep rendering and sections only appear once filled in.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('industry')->nullable()->index()->after('client');
            $table->string('location')->nullable()->after('industry');
            $table->string('duration')->nullable()->after('year');
            $table->string('website_url')->nullable()->after('duration');
            $table->text('challenge')->nullable()->after('summary');
            $table->text('approach')->nullable()->after('challenge');
            $table->text('outcome')->nullable()->after('approach');
            $table->json('metrics')->nullable()->after('outcome');
            $table->json('deliverables')->nullable()->after('metrics');
            $table->json('tech_stack')->nullable()->after('deliverables');
            $table->text('testimonial_quote')->nullable()->after('tech_stack');
            $table->string('testimonial_author')->nullable()->after('testimonial_quote');
            $table->string('testimonial_role')->nullable()->after('testimonial_author');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex(['industry']);
            $table->dropColumn([
                'industry', 'location', 'duration', 'website_url', 'challenge', 'approach', 'outcome',
                'metrics', 'deliverables', 'tech_stack', 'testimonial_quote', 'testimonial_author', 'testimonial_role',
            ]);
        });
    }
};
