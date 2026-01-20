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
        Schema::create('funding_applications', function (Blueprint $table) {
            $table->id();
            $table->string('funding_amount')->nullable();
            $table->string('business_start_date')->nullable();
            $table->string('gross_annual_sales')->nullable();
            $table->string('use_of_proceeds')->nullable();

            $table->string('company_name')->nullable();
            $table->string('street_address')->nullable();
            $table->string('city_state_zip1')->nullable();
            $table->string('business_phone')->nullable();
            $table->string('website')->nullable();
            $table->string('industry_type')->nullable();
            $table->string('corporate_structure')->nullable();
            $table->string('primary_contact')->nullable();
            $table->string('title')->nullable();
            $table->string('dba')->nullable();
            $table->string('mailing_address')->nullable();
            $table->string('city_state_zip2')->nullable();
            $table->string('business_fax')->nullable();
            $table->string('email')->nullable();
            $table->string('tax_id')->nullable();
            $table->string('state_of_incorporation')->nullable();
            $table->string('years_at_location')->nullable();
            $table->string('business_property_status')->nullable();
            $table->string('business_property_payment')->nullable();

            $table->string('name1')->nullable();
            $table->string('social_security_number1')->nullable();
            $table->string('date_of_birth1')->nullable();
            $table->string('cell1')->nullable();
            $table->string('address1')->nullable();
            $table->string('city_state_zip3')->nullable();
            $table->string('years_or_months_at_address1')->nullable();
            $table->string('ownership1')->nullable();

            $table->string('name2')->nullable();
            $table->string('social_security_number2')->nullable();
            $table->string('date_of_birth2')->nullable();
            $table->string('cell2')->nullable();
            $table->string('address2')->nullable();
            $table->string('city_state_zip4')->nullable();
            $table->string('years_or_months_at_address2')->nullable();
            $table->string('ownership2')->nullable();

            $table->string('have_any_weekly_payments')->nullable();
            $table->string('with_whome')->nullable();
            $table->string('remaining_balance')->nullable();
            $table->string('bankruptcy')->nullable();
            $table->string('seasonality')->nullable();
            $table->string('bank_statment_files')->nullable();
            $table->string('agree')->nullable();
            $table->string('signature')->nullable();
            $table->string('pdf')->nullable();
            $table->string('your_name')->nullable();
            $table->string('sign_date')->nullable();
            $table->string('signature2')->nullable();
             $table->string('your_name2')->nullable();
            $table->string('sign_date2')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('funding_applications');
    }
};
