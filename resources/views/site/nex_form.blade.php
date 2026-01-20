<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>NexEra Capital Group | Business Funding & Loan Solutions</title>
        <link rel="shortcut icon" href="{{url('site/images/favicon.png')}}" type="image/x-icon">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
        <!-- In <head> -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />

        <!-- Flatpickr CSS -->
        <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css" rel="stylesheet" />

        <!-- Bootstrap Icons -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

        <!-- <link rel="stylesheet" href="style.css" /> -->
        <style>
            body,
            html {
                height: 100%;
                margin: 0;
            }

            .bg-image {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: url("{{$nexEra_data != null ? asset('storage/'.$nexEra_data->nexera_bg_img) : asset('site/images/fun.jpg')}}") no-repeat center center/cover;
                filter: brightness(0.5);
                z-index: 0;
            }

            .form-container {
                background: rgba(255, 255, 255, 0.2);
                /*  backdrop-filter: blur(8px);           */
                /*  -webkit-backdrop-filter: blur(8px);   */
                border-radius: 12px;
                /*  border: 1px solid rgba(255, 255, 255, 0.18);*/
            }

            .input-icon {
                position: relative;
            }

            .input-icon i {
                position: absolute;
                right: 15px;
                top: 50%;
                transform: translateY(-50%);
                color: #0d6efd;
                pointer-events: none;
            }

            .input-icon input {
                padding-right: 2.5rem;
            }

            .label-style {
                font-size: 0.75rem;
                color: #1a1855;
                font-weight: bold;
            }

            .star {
                font-size: 1rem;
                color: darkred;
                font-weight: bold;
            }

            @media (min-width: 768px) {
                .form-container {
                    padding: 3rem 5rem !important;
                }
            }

            @media (min-width: 992px) {
                .form-container {
                    padding: 3rem 7rem !important;
                }
            }

            h1 {
                font-size: 1.8rem;
            }

            h2 {
                font-size: 1.2rem;
            }
        </style>
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-HF1X9K47VG"></script>
        <script>
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());

          gtag('config', 'G-HF1X9K47VG');
        </script>
    </head>
    <body>
        <div class="bg-image"></div>
        <div class="container position-relative z-1">
            <div class="row justify-content-center pt-5">
                <div class="col-md-8 col-lg-9 text-center">
                    <div class="text-center" style="font-family: 'Poppins', sans-serif;">
                        <h1 class="mb-1 fw-bold" style="font-size: 2.2rem;"><span style="color: #1ca1e3;"> NexEra </span><span style="color: #5cbf3b;">Capital Group</span></h1>
                        <h2 class="mb-2" style="font-size: 1.4rem; font-weight: 500;">
                            <span style="color: #1ca1e3;">SIMPLE</span>,
                            <span style="color: #5cbf3b;">FAST</span>
                            <span style="color: #333;">& CONVENIENT</span>
                        </h2>
                    </div>
                    <div class="form-container text-center rounded shadow p-3 p-sm-4 p-md-5">
                        <div class="row">
                            <div class="col-12">
                                <h5 class="mb-5">Welcome to the 1-Minute Application!</h5>
                                @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                @endif
                                <form action="{{route('applications.store')}}" method="POST" enctype="multipart/form-data" onsubmit="return handleFormSubmit();">
                                    @csrf
                                    <!-- Funding Information -->
                                    <div class="mb-2 text-start">
                                        <label for="businessName" class="form-label label-style" style="font-size: 2rem; color: #5cbf3b;">Funding Information</label>
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">What funding amount are you requesting? <span class="star">*</span></label>
                                        <input type="number" name="funding_amount" value="{{old('funding_amount')}}" class="form-control rounded-pill" id="" required />
                                        @error('funding_amount')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Business start date (MM/YYYY) <span class="star">*</span></label>
                                        <div class="input-icon">
                                            <input type="text" id="businessStartDate" class="form-control rounded-pill" name="business_start_date" value="{{old('business_start_date')}}" placeholder="MM/YYYY"  />
                                            <i class="bi bi-calendar-event"></i>
                                            @error('business_start_date')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">What are your gross annual sales? (Include cash, check and credit card payments) <span class="star">*</span></label>
                                        <input type="number" class="form-control rounded-pill" id="" name="gross_annual_sales" value="{{old('gross_annual_sales')}}" required />
                                        @error('gross_annual_sales')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Use of proceeds</label>
                                        <textarea class="form-control rounded-pill" name="use_of_proceeds"></textarea>
                                        @error('use_of_proceeds')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- Merchant Information -->
                                    <div class="mb-2 text-start">
                                        <label for="businessName" class="form-label label-style" style="font-size: 2rem; color: #5cbf3b;">Merchant Information</label>
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Company Name <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" id="" name="company_name" value="{{old('company_name')}}" required />
                                        @error('company_name')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Street Address <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" id="" name="street_address" value="{{old('street_address')}}" required />
                                        @error('street_address')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">City, State, Zip <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" id="" name="city_state_zip1" value="{{old('city_state_zip1')}}" required />
                                        @error('city_state_zip1')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Business Phone <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" id="" name="business_phone" value="{{old('business_phone')}}" required />
                                        @error('business_phone')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Website</label>
                                        <input type="text" class="form-control rounded-pill" id="" name="website" value="{{old('website')}}" />
                                        @error('website')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Industry Type <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" id="" name="industry_type" value="{{old('industry_type')}}" required />
                                        @error('industry_type')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Corporate Structure <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" id="" name="corporate_structure" value="{{old('corporate_structure')}}" required />
                                        @error('corporate_structure')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Primary Contact <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" id="" name="primary_contact" value="{{old('primary_contact')}}" required />
                                        @error('primary_contact')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Title <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" name="title" value="{{old('title')}}" id="" required />
                                        @error('title')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">DBA (If different)</label>
                                        <input type="text" class="form-control rounded-pill" id="" name="dba" value="{{old('dba')}}" />
                                        @error('dba')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Mailing Address</label>
                                        <input type="text" class="form-control rounded-pill" id="" name="mailing_address" value="{{old('mailing_address')}}" />
                                        @error('mailing_address')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">City, State, Zip</label>
                                        <input type="text" class="form-control rounded-pill" id="" name="city_state_zip2" value="{{old('city_state_zip2')}}" />
                                        @error('city_state_zip2')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Business Fax</label>
                                        <input type="text" class="form-control rounded-pill" id="" name="business_fax" value="{{old('business_fax')}}" />
                                        @error('business_fax')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Email <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" id="" name="email" value="{{old('email')}}" required />
                                        @error('email')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Tax ID <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" id="" name="tax_id" value="{{old('tax_id')}}" required />
                                        @error('tax_id')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">State of Incorporation</label>
                                        <input type="text" class="form-control rounded-pill" id="" name="state_of_incorporation" value="{{old('state_of_incorporation')}}" />
                                        @error('state_of_incorporation')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-4 text-start">
                                        <label for="businessName" class="form-label label-style">Years at This Location</label>
                                        <input type="text" class="form-control rounded-pill" id="" name="years_at_location" value="{{old('years_at_location')}}" />
                                        @error('years_at_location')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-3">
                                        <div class="form-row" style="display: flex; justify-content: space-between; align-items: center;">
                                            <label for="businessLoans" class="form-label label-style" style="flex: 1; text-align: left;">Business Property Status <span class="star">*</span></label>
                                            <div style="flex: 1; text-align: right;">
                                                <input class="form-check-input" type="radio" name="business_property_status" id="businessLoansYes2" value="Rent" required />
                                                <label class="form-check-label" for="businessLoansYes">Rent</label>
                                                <input class="form-check-input" type="radio" name="business_property_status" id="businessLoansNo2" value="Own" />
                                                <label class="form-check-label" for="businessLoansNo">Own</label>
                                            </div>
                                            @error('business_property_status')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Business Property Payment (Per Month) $ <span class="star">*</span></label>
                                        <input type="number" class="form-control rounded-pill" name="business_property_payment" name="years_at_location" value="{{old('business_property_payment')}}" id="" required />
                                        @error('business_property_payment')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- Business Owner/Officer #1 -->

                                    <div class="mb-2 text-start">
                                        <label for="businessName" class="form-label label-style" style="font-size: 2rem; color: #5cbf3b;">Business Owner/Officer #1</label>
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Name <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" id="" name="name1" value="{{old('name1')}}" required />
                                        @error('name1')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Social Security Number <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" id="" name="social_security_number1" value="{{old('social_security_number1')}}" required />
                                        @error('social_security_number1')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Date of Birth (MM/DD/YYYY) <span class="star">*</span></label>
                                        <div class="input-icon">
                                            <input type="text" id="owner1DOB" class="form-control" name="date_of_birth1" value="{{old('date_of_birth1')}}" placeholder="MM/DD/YYYY"  />
                                            <i class="bi bi-calendar-event"></i>
                                        </div>
                                        @error('date_of_birth1')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Cell <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" id="" name="cell1" value="{{old('cell1')}}" required />
                                        @error('cell1')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Address <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" id="" name="address1" value="{{old('address1')}}" required />
                                        @error('address1')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">City, State, Zip <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" id="" name="city_state_zip3" value="{{old('city_state_zip3')}}" required />
                                        @error('city_state_zip3')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Years/Months at Address <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" id="" name="years_or_months_at_address1" value="{{old('years_or_months_at_address1')}}" required />
                                        @error('years_or_months_at_address1')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Ownership % <span class="star">*</span></label>
                                        <input type="number" class="form-control rounded-pill" id="" name="ownership1" value="{{old('ownership1')}}" required />
                                        @error('ownership1')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- Business Owner/Officer #2 -->

                                    <div class="mb-2 text-start">
                                        <label for="businessName" class="form-label label-style" style="font-size: 2rem; color: #5cbf3b;">Business Owner/Officer #2 (IF APPLICABLE)</label>
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Name</label>
                                        <input type="text" class="form-control rounded-pill" id="" name="name2" value="{{old('name2')}}" />
                                        @error('name2')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Social Security Number</label>
                                        <input type="text" class="form-control rounded-pill" id="" name="social_security_number2" value="{{old('social_security_number2')}}" />
                                        @error('social_security_number2')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Date of Birth (MM/DD/YYYY)</label>
                                        <div class="input-icon">
                                            <input type="text" id="owner1DOB456" class="form-control" name="date_of_birth2" value="{{old('date_of_birth2')}}" placeholder="MM/DD/YYYY" />
                                            <i class="bi bi-calendar-event"></i>
                                        </div>
                                        @error('date_of_birth2')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Cell</label>
                                        <input type="text" class="form-control rounded-pill" id="" name="cell2" value="{{old('cell2')}}" />
                                        @error('cell2')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Address</label>
                                        <input type="text" class="form-control rounded-pill" id="" name="address2" value="{{old('address2')}}" />
                                        @error('address2')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">City, State, Zip</label>
                                        <input type="text" class="form-control rounded-pill" id="" name="city_state_zip4" value="{{old('city_state_zip4')}}" />
                                        @error('city_state_zip4')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Years/Months at Address</label>
                                        <input type="text" class="form-control rounded-pill" id="" name="years_or_months_at_address2" value="{{old('years_or_months_at_address2')}}" />
                                        @error('years_or_months_at_address2')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Ownership %</label>
                                        <input type="number" class="form-control rounded-pill" id="" name="ownership2" value="{{old('ownership2')}}" />
                                        @error('ownership2')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- Miscellaneous Information -->

                                    <div class="mb-2 text-start">
                                        <label for="businessName" class="form-label label-style" style="font-size: 2rem; color: #5cbf3b;">Miscellaneous Information</label>
                                    </div>
                                    <div class="form-group">
                                        <div class="form-row" style="display: flex; justify-content: space-between; align-items: center;">
                                            <label for="businessLoans" class="form-label label-style" style="flex: 1; text-align: left; font-size: 0.75rem; color: #1a1855;">
                                                Do you have any outstanding business loans, advances, or lines of credit that involve daily or weekly payments?
                                            </label>
                                            <div style="flex: 1; text-align: right;">
                                                <input class="form-check-input" type="radio" name="have_any_weekly_payments" id="businessLoansYes" value="yes" />
                                                <label class="form-check-label" for="businessLoansYes">Yes</label>
                                                <input class="form-check-input" type="radio" name="have_any_weekly_payments" id="businessLoansNo" value="no" />
                                                <label class="form-check-label" for="businessLoansNo">No</label>
                                                @error('have_any_weekly_payments')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div id="additionalFields" style="display: none; margin-top: 15px;">
                                            <div class="mb-3 text-start">
                                                <label for="businessName" class="form-label label-style">If yes, with whom ?</label>
                                                <input type="text" class="form-control rounded-pill" id="" name="with_whome" value="{{old('with_whome')}}" />
                                                @error('with_whome')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="mb-3 text-start">
                                                <label for="businessName" class="form-label label-style">And what is the remaining balance? ($)</label>
                                                <input type="number" class="form-control rounded-pill" id="" name="remaining_balance" value="{{old('remaining_balance')}}" />
                                                @error('remaining_balance')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-row mt-3" style="display: flex; justify-content: space-between; align-items: center;">
                                            <label for="bankruptcy" class="form-label label-style" style="flex: 1; text-align: left; font-size: 0.75rem; color: #1a1855;">
                                                Are you contemplating filing for bankruptcy?
                                            </label>
                                            <div style="flex: 1; text-align: right;">
                                                <input class="form-check-input" type="radio" name="bankruptcy" id="bankruptcyYes" value="yes" />
                                                <label class="form-check-label" for="bankruptcyYes">Yes</label>
                                                <input class="form-check-input" type="radio" name="bankruptcy" id="bankruptcyNo" value="no" />
                                                <label class="form-check-label" for="bankruptcyNo">No</label>
                                                @error('bankruptcy')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-row mt-3" style="display: flex; justify-content: space-between; align-items: center;">
                                            <label for="seasonality" class="form-label label-style" style="flex: 1; text-align: left; font-size: 0.75rem; color: #1a1855;">
                                                Is there seasonality in your business?
                                            </label>
                                            <div style="flex: 1; text-align: right;">
                                                <input class="form-check-input" type="radio" name="seasonality" id="seasonalityYes" value="yes" />
                                                <label class="form-check-label" for="seasonalityYes">Yes</label>
                                                <input class="form-check-input" type="radio" name="seasonality" id="seasonalityNo" value="no" />
                                                <label class="form-check-label" for="seasonalityNo">No</label>
                                                @error('seasonality')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4 text-start">
                                        <label for="businessName" class="form-label label-style">Business Bank Statements <span class="star">*</span></label>
                                        <label for="fileUpload" class="btn w-100 rounded-pill" style="background-color: white; color: #1a1855; cursor: pointer; font-weight: bold;">
                                            Click to attach your 4 most recent bank statements +
                                        </label>
                                        <input id="fileUpload" type="file" multiple style="display: none;" name="bank_statment_files[]" onchange="handleFileUpload(this)"  />
                                        <p id="fileCount" style="font-size: 0.85rem; color: #1a1855; margin-top: 10px;"></p>
                                        @error('bank_statment_files')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-4 mt-5 text-start">
                                        <label for="businessName" class="form-label label-style">Terms Of Service</label>
                                        <div class="form-control rounded-4" style="font-size: 0.9rem; color: #1a1855; text-align: justify; padding: 15px; border: 1px solid #ddd; border-radius: 4px; height: 8rem; overflow-y: scroll;">
                                            The Merchant and Owner(s) / Officer(s) identified above (individually, an "Applicant") each represents, acknowledges and agrees that (1) all information and documents provided to Representative
                                            including credit card processor statements are true, accurate and complete, (2) Applicant will immediately notify Representative of any change in such information or financial condition, (3)
                                            Applicant authorizes Representative to disclose all information and documents that Representative may obtain including credit reports to other persons or entities (collectively, "Assignees") that
                                            may be involved with or acquire commercial loans having daily repayment features or purchases of future receivables including Merchant Cash Advance transactions, including without limitation the
                                            application there for (collectively, "Transactions"), and each assignee is authorized to use such information and documents, and share such information and documents with other Assignees, in
                                            connection with potential Transactions. (4) Representative and each Assignee will rely upon the accuracy and completeness of such information and documents. (5) Representative, Assignees, and each
                                            of their representatives, successors, assigns and designees (collectively, "Recipients") are authorized to request and receive any investigative reports, credit reports, statements from creditors
                                            or financial institutions, verification of information, or any other information that a Recipient deems necessary, (6) Applicant waives and releases any claims against Recipients and any
                                            information-providers arising from any act or omission relating to the requesting, receiving or release of information, and (7) each Owner/Officer represents that he or she is authorized to sign
                                            this form on behalf of Merchant. A copy of this authorization may be accepted as an original. The term "Representative" shall mean any funding source looking to offer, make available, or provide
                                            to the Merchant access to loans or Merchant cash advances based on such Merchant's future receivables or sales and/or structured with periodic repayment feature.Applicants agree that any
                                            pre-qualified offers made by or on behalf of NexEra Capital Group LLC. are confidential and may not be disclosed to third parties (other than to Applicants' legal or financial advisors or as by
                                            law), except NexEra Capital Group LLC's express, written direction.
                                        </div>
                                    </div>
                                    <div class="mb-4 text-start">
                                        <input class="form-check-input" type="radio" name="agree" id="" value="agree" required />
                                        <label class="form-check-label" for="bankruptcyNo" style="color: #1a1855;">I agree to the Terms of Service <span class="star">*</span></label>
                                        @error('agree')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Your Signature <span class="star">*</span></label>
                                    </div>
                                    <div class="mb-3 text-start">
                                        <div class="signature-wrapper">
                                            <canvas id="signature-pad" class="rounded-4" style="width: 100%; height: auto;"></canvas>
                                            <div style="text-align: right;">
                                                <button type="button" id="clear-signature" style="all: unset; cursor: pointer; font-weight: bold;" class="btn-style">Clear</button>
                                            </div>
                                            <input type="hidden" name="signature" id="signature" required />
                                            @error('signature')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Your Name <span class="star">*</span></label>
                                        <input type="text" class="form-control rounded-pill" id="" name="your_name" value="{{old('your_name')}}" required />
                                        @error('your_name')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="businessName" class="form-label label-style">Date (MM/DD/YYYY) <span class="star">*</span></label>
                                        <div class="input-icon">
                                            <input type="text" id="owner1DOB023" class="form-control" name="sign_date" value="{{old('sign_date')}}" placeholder="MM/DD/YYYY"  />
                                            <i class="bi bi-calendar-event"></i>
                                        </div>
                                        @error('sign_date')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div id="second-owner-section" style="display: none;">
                                        <div class="mb-2 text-start">
                                            <label for="businessName" class="form-label label-style" style="font-size: 2rem; color: #5cbf3b;">Second Owner</label>
                                        </div>
                                        <div class="mb-3 text-start">
                                            <label for="businessName" class="form-label label-style">Second Owner Signature <span class="star">*</span></label>
                                        </div>
                                        <div class="mb-3 text-start">
                                            <div class="signature-wrapper">
                                                <canvas id="signature-pad2" class="rounded-4" style="width: 100%; height: auto;"></canvas>
                                                <div style="text-align: right;">
                                                    <button type="button" id="clear-signature2" style="all: unset; cursor: pointer; font-weight: bold;" class="btn-style">Clear</button>
                                                </div>
                                                <input type="hidden" name="signature2" id="signature2" />
                                                @error('signature2')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="mb-3 text-start">
                                            <label for="businessName" class="form-label label-style">Second Owner Name <span class="star">*</span></label>
                                            <input type="text" class="form-control rounded-pill" id="" name="your_name2" value="{{old('your_name2')}}" />
                                            @error('your_name2')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3 text-start">
                                            <label for="businessName" class="form-label label-style">Date (MM/DD/YYYY) <span class="star">*</span></label>
                                            <div class="input-icon">
                                                <input type="text" id="owner1DOB123" class="form-control" name="sign_date2" value="{{old('sign_date2')}}" placeholder="MM/DD/YYYY" />
                                                <i class="bi bi-calendar-event"></i>
                                            </div>
                                            @error('sign_date2')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- Add more fields here, they will push content downward only -->
                                    <button type="submit" class="btn w-50 mt-3 rounded-pill" style="background-color: #1a1855; color: white;" id="submitButton">Submit</button>
                                    <p id="loadingMessage" style="display: none;">Submitting...</p>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script> -->

        <!-- Flatpickr JS -->
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

        <!-- Month Select Plugin for Flatpickr -->
        <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css" />

        <!-- Signature Pad library -->
        <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

        <script>
            // Setup Signature Pad
            const canvas = document.getElementById("signature-pad");
            const signaturePad = new SignaturePad(canvas, {
                backgroundColor: "rgba(255, 255, 255, 255)",
                penColor: "#222",
            });

            // Resize for high-DPI screens
            function resizeCanvas() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = 200 * ratio; // Fixed height
                canvas.getContext("2d").scale(ratio, ratio);
                signaturePad.clear();
            }

            window.addEventListener("resize", resizeCanvas);
            resizeCanvas();

            // Clear button
            document.getElementById("clear-signature").addEventListener("click", () => signaturePad.clear());

            // Capture signature before submit
            function captureSignature() {
                if (signaturePad.isEmpty()) {
                    alert("Please provide a signature before submitting.");
                    return false;
                }

                const dataURL = signaturePad.toDataURL("image/png");
                document.getElementById("signature").value = dataURL;
                return true;
            }
        </script>

        <script>
            // Setup Signature Pad 2
            const canvas2 = document.getElementById("signature-pad2");
            const signaturePad2 = new SignaturePad(canvas2, {
                backgroundColor: "rgba(255, 255, 255, 255)",
                penColor: "#222",
            });

            // Resize for high-DPI screens
            function resizeCanvas2() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas2.width = canvas2.offsetWidth * ratio;
                canvas2.height = 200 * ratio; // Fixed height
                canvas2.getContext("2d").scale(ratio, ratio);
                signaturePad2.clear();
            }

            window.addEventListener("resize", resizeCanvas2);
            // resizeCanvas2();

            // Clear button
            document.getElementById("clear-signature2").addEventListener("click", () => signaturePad2.clear());

            // Capture signature 2 before submit
            function captureSignature2() {
                if (signaturePad2.isEmpty()) {
                    alert("Please provide the second signature before submitting.");
                    return false;
                }

                const dataURL2 = signaturePad2.toDataURL("image/png");
                document.getElementById("signature2").value = dataURL2;
                return true;
            }
        </script>

        {{--
        <script>
            function handleFileUpload(input) {
                const maxFiles = 4;
                const fileCountDisplay = document.getElementById("fileCount");
                const files = input.files;

                if (files.length > maxFiles) {
                    fileCountDisplay.textContent = `You can only upload up to ${maxFiles} files. Please remove extra files.`;
                    input.value = ""; // Clear the selected files
                } else {
                    const fileNames = Array.from(files)
                        .map((file) => file.name)
                        .join(", ");
                    fileCountDisplay.textContent = `${files.length} file(s) selected: ${fileNames}`;
                }
            }
        </script>
        --}}
        <script>
            function handleFileUpload(input) {
                const maxFiles = 4;
                const fileCountDisplay = document.getElementById("fileCount");
                const files = input.files;

                // Clear previous messages and classes
                fileCountDisplay.textContent = "";
                fileCountDisplay.classList.remove("text-danger");
                input.classList.remove("is-invalid");

                // Check: No file selected
                if (files.length === 0) {
                    fileCountDisplay.textContent = "At least one file is required.";
                    fileCountDisplay.classList.add("text-danger");
                    input.classList.add("is-invalid");
                    return false;
                }

                // Check: Too many files
                if (files.length > maxFiles) {
                    fileCountDisplay.textContent = `You can only upload up to ${maxFiles} files. Please remove extra files.`;
                    fileCountDisplay.classList.add("text-danger");
                    input.classList.add("is-invalid");
                    //  DO NOT clear the input here
                    return false;
                }

                // Success
                const fileNames = Array.from(files)
                    .map((file) => file.name)
                    .join(", ");
                fileCountDisplay.textContent = `${files.length} file(s) selected: ${fileNames}`;
                fileCountDisplay.classList.remove("text-danger");
                input.classList.remove("is-invalid");
                return true;
            }
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const businessLoansYes = document.getElementById("businessLoansYes");
                const businessLoansNo = document.getElementById("businessLoansNo");
                const additionalFields = document.getElementById("additionalFields");

                businessLoansYes.addEventListener("change", function () {
                    if (this.checked) {
                        additionalFields.style.display = "block";
                    }
                });

                businessLoansNo.addEventListener("change", function () {
                    if (this.checked) {
                        additionalFields.style.display = "none";
                    }
                });
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                flatpickr("#owner1DOB2", {
                    dateFormat: "m/d/Y", // Format as MM/DD/YYYY
                    defaultDate: new Date(), // Set the current date
                });
            });
            // Business Start Date: Month/Year only
            flatpickr("#businessStartDate", {
                dateFormat: "m/Y",
                plugins: [
                    new monthSelectPlugin({
                        shorthand: true,
                        dateFormat: "m/Y",
                        altFormat: "F Y",
                    }),
                ],
            });

            // Owner 1 Date of Birth: Day/Month/Year, cannot pick future dates
            flatpickr("#owner1DOB", {
                dateFormat: "m/d/Y",
                maxDate: "today",
                defaultDate: new Date(),
            });
            //2nd owner date of birth
            flatpickr("#owner1DOB456", {
                dateFormat: "m/d/Y",
                maxDate: "today",
                defaultDate: new Date(),
            });
            //sign1
            flatpickr("#owner1DOB023", {
                dateFormat: "m/d/Y",
                maxDate: "today",
                defaultDate: new Date(),
            });
            //sign2
            flatpickr("#owner1DOB123", {
                dateFormat: "m/d/Y",
                maxDate: "today",
                defaultDate: new Date(),
            });
        </script>
        <script>
            function disableButton() {
                document.getElementById("submitButton").disabled = true; // Disable the button
                document.getElementById("loadingMessage").style.display = "block"; // Show loading message
            }
        </script>
        <script>
            function checkSecondOwnerFields() {
                const fields = ["name2", "social_security_number2", "date_of_birth2", "cell2", "address2", "city_state_zip4", "years_or_months_at_address2", "ownership2"];

                const section = document.getElementById("second-owner-section");

                // Check if any of the fields are filled
                const anyFilled = fields.some((name) => {
                    const el = document.querySelector(`[name="${name}"]`);
                    return el && el.value.trim() !== "";
                });

                // Check if any validation error exists inside the section
                const hasErrors = section.querySelectorAll(".alert-danger").length > 0;

                // Show section if any input is filled OR if any validation error exists
                if (anyFilled || hasErrors) {
                    section.style.display = "block";

                    setTimeout(() => {
                        resizeCanvas2(); // Recalculate canvas size
                    }, 100);
                } else {
                    section.style.display = "none";
                }
            }

            window.addEventListener("DOMContentLoaded", () => {
                checkSecondOwnerFields();

                // Watch input fields dynamically
                const fieldsToWatch = ["name2", "social_security_number2", "date_of_birth2", "cell2", "address2", "city_state_zip4", "years_or_months_at_address2", "ownership2"];

                fieldsToWatch.forEach((name) => {
                    const input = document.querySelector(`[name="${name}"]`);
                    if (input) {
                        input.addEventListener("input", checkSecondOwnerFields);
                    }
                });
            });
        </script>
        {{--
        <script>
            function handleFormSubmit() {
                const isFirstValid = captureSignature();

                const secondSection = document.getElementById("second-owner-section");
                const isSecondSectionVisible = secondSection && window.getComputedStyle(secondSection).display !== "none";

                if (isSecondSectionVisible) {
                    const isSecondValid = captureSignature2();
                    if (isFirstValid && isSecondValid) {
                        disableButton(); //  Only disable here
                        return true;
                    }
                    return false;
                }

                if (isFirstValid) {
                    disableButton(); //  Also handle case with only one signature
                    return true;
                }

                return false;
            }
        </script>
        --}}
        <script>
            function handleFormSubmit() {
                const isFirstValid = captureSignature();

                const businessStartDateInput = document.getElementById("businessStartDate");
                if (!businessStartDateInput.value.trim()) {
                    businessStartDateInput.classList.add("is-invalid"); // Optional: add red border
                    businessStartDateInput.focus();
                    return false;
                } else {
                    businessStartDateInput.classList.remove("is-invalid"); // Remove error class if filled
                }

                const ownerDOBInput = document.getElementById("owner1DOB");
                if (!ownerDOBInput.value.trim()) {
                    ownerDOBInput.classList.add("is-invalid");
                    ownerDOBInput.focus();
                    return false;
                } else {
                    ownerDOBInput.classList.remove("is-invalid");
                }

                const fileInput = document.getElementById("fileUpload");
                const isFilesValid = handleFileUpload(fileInput);

                if (!isFilesValid) {
                    // Scroll to visible label
                    const label = document.querySelector('label[for="fileUpload"]');
                    if (label) {
                        label.scrollIntoView({ behavior: "smooth", block: "center" });
                    }
                    return false;
                }

                const signDateInput = document.getElementById("owner1DOB023");
                if (!signDateInput.value.trim()) {
                    signDateInput.classList.add("is-invalid");
                    signDateInput.focus();
                    return false;
                } else {
                    signDateInput.classList.remove("is-invalid");
                }

                const secondSection = document.getElementById("second-owner-section");
                const isSecondSectionVisible = secondSection && window.getComputedStyle(secondSection).display !== "none";

                if (isSecondSectionVisible) {
                    const isSecondValid = captureSignature2();
                    if (isFirstValid && isSecondValid) {
                        disableButton();
                        return true;
                    }
                    return false;
                }

                if (isFirstValid) {
                    disableButton();
                    return true;
                }

                return false;
            }
        </script>
    </body>
</html>
