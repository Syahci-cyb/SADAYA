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
        Schema::table('memberships', function (Blueprint $table) {
            // Modify existing columns to be nullable
            $table->string('field_of_interest')->nullable()->change();
            $table->text('motivation')->nullable()->change();

            // Section 1: Data Pribadi & Identitas
            $table->string('first_name')->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('nickname')->nullable()->after('last_name');
            $table->string('place_of_birth')->after('nickname');
            $table->integer('age')->nullable()->after('dob');
            $table->string('religion')->after('age');
            $table->string('personal_status')->nullable()->after('gender');
            $table->string('blood_type')->nullable()->after('personal_status');
            $table->string('citizenship')->after('blood_type');
            $table->json('social_media')->nullable()->after('phone');

            // Section 2: Riwayat Pendidikan & Organisasi
            $table->string('last_education')->after('social_media');
            $table->json('organizational_history')->after('last_education');
            $table->string('organizational_history_other')->nullable()->after('organizational_history');

            // Section 3: Status Keluarga
            $table->string('marital_status')->after('organizational_history_other');
            $table->string('spouse_name')->nullable()->after('marital_status');
            $table->string('spouse_occupation')->nullable()->after('spouse_name');
            $table->integer('children_count')->nullable()->after('spouse_occupation');
            $table->integer('family_members_count')->nullable()->after('children_count');

            // Section 4: Alamat Domisili Sekarang
            $table->string('rt_rw')->after('address');
            $table->string('village')->after('rt_rw');
            $table->string('district')->after('village');
            $table->string('city')->after('district');
            $table->string('province')->after('city');
            $table->integer('residence_duration')->after('province');
            $table->string('residence_status')->after('residence_duration');

            // Section 5: Keahlian & Pekerjaan
            $table->json('skills')->nullable()->after('residence_status');
            $table->string('skills_other')->nullable()->after('skills');
            $table->string('occupation')->after('skills_other');
            $table->string('workplace')->nullable()->after('occupation');
            $table->string('position')->nullable()->after('workplace');
            $table->string('work_duration')->nullable()->after('position');
            $table->string('monthly_income')->nullable()->after('work_duration');
            $table->integer('dependents_count')->nullable()->after('monthly_income');
            $table->json('vehicles')->nullable()->after('dependents_count');
            $table->json('social_assistance')->nullable()->after('vehicles');
            $table->string('social_assistance_other')->nullable()->after('social_assistance');
            $table->string('economic_condition')->after('social_assistance_other');

            // Section 6: Usaha/UMKM
            $table->string('has_business')->after('economic_condition');
            $table->string('business_name')->nullable()->after('has_business');
            $table->string('business_type')->nullable()->after('business_name');
            $table->integer('business_duration')->nullable()->after('business_type');
            $table->text('business_address')->nullable()->after('business_duration');
            $table->text('business_products')->nullable()->after('business_address');
            $table->integer('business_employees_count')->nullable()->after('business_products');
            $table->json('business_promotions')->nullable()->after('business_employees_count');
            $table->string('business_promotions_other')->nullable()->after('business_promotions');
            $table->json('business_legalities')->nullable()->after('business_promotions_other');
            $table->string('business_legalities_other')->nullable()->after('business_legalities');
            $table->text('business_constraints')->nullable()->after('business_legalities_other');

            // Section 7: Kesehatan & Kontak Darurat
            $table->text('medical_history')->nullable()->after('business_constraints');
            $table->text('disability')->nullable()->after('medical_history');
            $table->string('has_insurance')->after('disability');
            $table->string('emergency_contact_phone')->nullable()->after('has_insurance');
            $table->string('emergency_contact_relationship')->nullable()->after('emergency_contact_phone');

            // Section 8: Keanggotaan, Partisipasi & Komitmen
            $table->json('mpsi_membership_type')->after('emergency_contact_relationship');
            $table->json('monthly_donation_amount')->nullable()->after('mpsi_membership_type');
            $table->string('monthly_donation_amount_other')->nullable()->after('monthly_donation_amount');
            $table->json('mpsi_savings_program')->nullable()->after('monthly_donation_amount_other');
            $table->string('mpsi_savings_program_other')->nullable()->after('mpsi_savings_program');
            $table->text('expected_program')->nullable()->after('mpsi_savings_program_other');
            $table->text('suggestions')->nullable()->after('expected_program');
            $table->string('ready_to_be_board')->nullable()->after('suggestions');
            $table->string('board_position_interest')->nullable()->after('ready_to_be_board');
            $table->string('ready_to_be_committee')->nullable()->after('board_position_interest');
            $table->string('committee_position_interest')->nullable()->after('ready_to_be_committee');
            $table->string('photo')->nullable()->after('committee_position_interest');
            $table->boolean('statement_accepted')->default(false)->after('photo');
            $table->date('statement_date')->nullable()->after('statement_accepted');
            $table->text('signature')->nullable()->after('statement_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('memberships', function (Blueprint $table) {
            $table->string('field_of_interest')->nullable(false)->change();
            $table->text('motivation')->nullable(false)->change();

            $table->dropColumn([
                'first_name',
                'last_name',
                'nickname',
                'place_of_birth',
                'age',
                'religion',
                'personal_status',
                'blood_type',
                'citizenship',
                'social_media',
                'last_education',
                'organizational_history',
                'organizational_history_other',
                'marital_status',
                'spouse_name',
                'spouse_occupation',
                'children_count',
                'family_members_count',
                'rt_rw',
                'village',
                'district',
                'city',
                'province',
                'residence_duration',
                'residence_status',
                'skills',
                'skills_other',
                'occupation',
                'workplace',
                'position',
                'work_duration',
                'monthly_income',
                'dependents_count',
                'vehicles',
                'social_assistance',
                'social_assistance_other',
                'economic_condition',
                'has_business',
                'business_name',
                'business_type',
                'business_duration',
                'business_address',
                'business_products',
                'business_employees_count',
                'business_promotions',
                'business_promotions_other',
                'business_legalities',
                'business_legalities_other',
                'business_constraints',
                'medical_history',
                'disability',
                'has_insurance',
                'emergency_contact_phone',
                'emergency_contact_relationship',
                'mpsi_membership_type',
                'monthly_donation_amount',
                'monthly_donation_amount_other',
                'mpsi_savings_program',
                'mpsi_savings_program_other',
                'expected_program',
                'suggestions',
                'ready_to_be_board',
                'board_position_interest',
                'ready_to_be_committee',
                'committee_position_interest',
                'photo',
                'statement_accepted',
                'statement_date',
                'signature',
            ]);
        });
    }
};
