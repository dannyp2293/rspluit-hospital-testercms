<?php

use App\Http\Controllers\AdminPage\ApiController;
use App\Http\Controllers\AdminPage\ArticleController;
use App\Http\Controllers\AdminPage\BookAppointmentController;
use App\Http\Controllers\AdminPage\ComposerController;
use App\Http\Controllers\AdminPage\PartnerController;
use App\Http\Controllers\AdminPage\ServiceCenterController;
use App\Http\Controllers\AdminPage\SliderController;
use App\Http\Controllers\AdminPage\TestimonialController;
use App\Http\Controllers\AdminPage\DoctorController;
use App\Http\Controllers\AdminPage\DoctorLeaveController;
use App\Http\Controllers\AdminPage\PromotionController;
use App\Http\Controllers\AdminPage\SettingController;
use App\Http\Controllers\AdminPage\UserController;
use App\Http\Controllers\AdminPage\ProfileController;
use App\Http\Controllers\AdminPage\MedicalSpecialtyController;
use App\Http\Controllers\AdminPage\NationalHolidayController;
use App\Http\Controllers\AdminPage\PatientQuestionController;
use App\Http\Controllers\AdminPage\McuPackageController;
use App\Http\Controllers\AdminPage\McuSuggestionTemplateController;
use App\Http\Controllers\FrontPageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\AdminPage\LogViewerController;
use App\Http\Controllers\AdminPage\McuRecordController;
use App\Http\Controllers\AdminPage\McuCompanyController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Symfony\Component\Process\Process;
use Illuminate\Support\Str;



Route::group(['prefix' => 'pluit/admin'], function () {
    Auth::routes([
        'register' => false, // Registration Routes...
        'reset' => false, // Password Reset Routes...
        'verify' => false, // Email Verification Routes...
    ]);
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('localization/{lang}', [LocalizationController::class, 'setLocalization'])->name('localization.set');

/* Frontpage */
Route::get('/', [FrontPageController::class, 'index'])->name('frontpage.home');
Route::get('about', [FrontPageController::class, 'about'])->name('frontpage.about');
Route::get('inpatient-room', [FrontPageController::class, 'inpatientRoom'])->name('frontpage.inpatientRoom');

// Ask Doctor
Route::get('ask-doctor', [FrontPageController::class, 'askDoctor'])->name('frontpage.askDoctor');
Route::post('ask-doctor/submit', [FrontPageController::class, 'submitAskDoctor'])->name('frontpage.submitAskDoctor');

// Schedule Doctor
Route::get('schedule-doctor', [FrontPageController::class, 'scheduleDoctor'])->name('frontpage.scheduleDoctor');
Route::get('schedule-doctor/search', [FrontPageController::class, 'searchDoctor'])->name('frontpage.searchDoctor');
Route::get('schedule-doctor/search/alphabet/{letter_name}', [FrontPageController::class, 'searchDoctorByAlphabet'])->name('frontpage.searchDoctorByAlphabet');

// Articles
Route::get('list/article', [FrontPageController::class, 'listArticle'])->name('frontpage.listArticle');
Route::get('detail/article/{slug}', [FrontPageController::class, 'detailArticle'])->name('frontpage.detailArticle');
Route::get('list/partner', [FrontPageController::class, 'listPartner'])->name('frontpage.listPartner');

// Doctors
// Route::get('list/doctors', [FrontPageController::class, 'listDoctor'])->name('frontpage.listDoctor');
Route::get('detail/data/doctor/{slug}', [FrontPageController::class, 'detailDoctor'])->name('frontpage.detailDoctor');

// Service Centers
Route::get('detail/service-center/{slug}', [FrontPageController::class, 'detailServiceCenter'])->name('frontpage.detailServiceCenter');

// Promotions
Route::get('detail/promotion/{slug}', [FrontPageController::class, 'detailPromotion'])->name('frontpage.detailPromotion');

// Testimonial
Route::get('detail/testimonial/{slug}', [FrontPageController::class, 'detailTestimonial'])->name('frontpage.detailTestimonial');

// Privacy Policy
Route::get('privacy-policy', [FrontPageController::class, 'privacyPolicy'])->name('frontpage.privacyPolicy');

// Halaman umum booking (tanpa dokter tertentu)
Route::get('appointment/book', [FrontPageController::class, 'appointmentBook'])->name('frontpage.appointmentBook');
// Halaman booking dengan slug dokter → parameter opsional
Route::get('appointment/book/{slug}', [FrontPageController::class, 'appointmentBookWithDoctor'])->name('frontpage.appointmentBook.withDoctor');
Route::post('appointment/check/available/times', [FrontPageController::class, 'appointmentCheckAvailableTimes'])->name('frontpage.appointmentCheckAvailableTimes');
Route::post('appointment/get/available/dates', [FrontPageController::class, 'appointmentGetAvailableDates'])->name('frontpage.appointmentGetAvailableDates');
Route::post('appointment/get-available-and-leave-dates', [FrontPageController::class, 'appointmentGetAvailableAndLeaveDates'])->name('frontpage.appointmentGetAvailableAndLeaveDates');
Route::post('appointment/store', [FrontPageController::class, 'appointmentStore'])->name('frontpage.appointmentStore');
Route::get('appointment/get/doctor/info/{slug}', [FrontPageController::class, 'appointmentGetInfoDoctor'])->name('frontpage.appointmentGetInfoDoctor');

// MCU Registration
Route::get('mcu-register', [FrontPageController::class, 'mcuRegister'])->name('frontpage.mcu-register');
Route::post('mcu-register/store', [FrontPageController::class, 'mcuRegisterStore'])->name('frontpage.mcu-register.store');
Route::post('mcu-register/step-2', [FrontPageController::class, 'mcuRegisterStepTwo'])->name('frontpage.mcu-register.step2');

// Get Location Indonesia
Route::get('cities/{province_id}', [LocationController::class, 'getCities']);
Route::get('districts/{city_id}', [LocationController::class, 'getDistricts']);
Route::get('villages/{district_id}', [LocationController::class, 'getVillages']);

// Adminpage
Route::group(['middleware' => ['auth', 'role:superadmin|marketing']], function () {
    Route::prefix('sliders')->group(function () {
        Route::name('sliders.')->group(function () {
            Route::get('index', [SliderController::class, 'index'])->name('index');
            Route::get('create', [SliderController::class, 'create'])->name('create');
            Route::post('store', [SliderController::class, 'store'])->name('store');
            Route::get('edit/{id}', [SliderController::class, 'edit'])->name('edit');
            Route::patch('update/{id}', [SliderController::class, 'update'])->name('update');
            Route::delete('destroy/{id}', [SliderController::class, 'destroy'])->name('destroy');
        });
    });

    Route::prefix('service-centers')->group(function () {
        Route::name('service-centers.')->group(function () {
            Route::get('index', [ServiceCenterController::class, 'index'])->name('index');
            Route::get('create', [ServiceCenterController::class, 'create'])->name('create');
            Route::post('store', [ServiceCenterController::class, 'store'])->name('store');
            Route::get('edit/{id}', [ServiceCenterController::class, 'edit'])->name('edit');
            Route::patch('update/{id}', [ServiceCenterController::class, 'update'])->name('update');
            Route::delete('destroy/{id}', [ServiceCenterController::class, 'destroy'])->name('destroy');
            Route::post('ckeditor/upload/image', [ServiceCenterController::class, 'uploadImage'])->name('ckeditorUploadImage');
        });
    });

    Route::prefix('testimonials')->group(function () {
        Route::name('testimonials.')->group(function () {
            Route::get('index', [TestimonialController::class, 'index'])->name('index');
            Route::get('create', [TestimonialController::class, 'create'])->name('create');
            Route::post('store', [TestimonialController::class, 'store'])->name('store');
            Route::get('edit/{id}', [TestimonialController::class, 'edit'])->name('edit');
            Route::patch('update/{id}', [TestimonialController::class, 'update'])->name('update');
            Route::delete('destroy/{id}', [TestimonialController::class, 'destroy'])->name('destroy');
            Route::post('ckeditor/upload/image', [ArticleController::class, 'uploadImage'])->name('ckeditorUploadImage');
        });
    });

    Route::prefix('patient-questions')->name('patient-questions.')->group(function () {
        Route::get('index', [PatientQuestionController::class, 'index'])->name('index');
        Route::get('data', [PatientQuestionController::class, 'data'])->name('data'); // untuk DataTables
        Route::post('update-checkbox', [PatientQuestionController::class, 'updateCheckbox'])->name('updateCheckbox'); // update realtime
    });

    Route::prefix('holidays')->name('holidays.')->group(function () {
        Route::get('index', [NationalHolidayController::class, 'index'])->name('index');
        Route::get('create', [NationalHolidayController::class, 'create'])->name('create');
        Route::post('store', [NationalHolidayController::class, 'store'])->name('store');
        Route::get('edit/{nationalholiday}', [NationalHolidayController::class, 'edit'])->name('edit');
        Route::delete('destroy/{nationalholiday}', [NationalHolidayController::class, 'destroy'])->name('destroy');
        Route::patch('update/{nationalholiday}', [NationalHolidayController::class, 'update'])->name('update');
    });
});

Route::prefix('doctors')->group(function () {
    Route::name('doctors.')->group(function () {
        Route::get('index', [DoctorController::class, 'index'])->name('index');
        Route::get('create', [DoctorController::class, 'create'])->name('create');
        Route::post('store', [DoctorController::class, 'store'])->name('store');
        Route::get('edit/{id}', [DoctorController::class, 'edit'])->name('edit');
        Route::get('schedule/{id}', [DoctorController::class, 'getSchedule'])->name('getSchedule');
        Route::get('schedule/edit/{id}', [DoctorController::class, 'editSchedule'])->name('editSchedule');
        Route::patch('schedule/update/{id}', [DoctorController::class, 'updateSchedule'])->name('updateSchedule');
        Route::delete('schedule/delete/{id}', [DoctorController::class, 'deleteSchedule'])->name('deleteSchedule');
        Route::patch('update/{id}', [DoctorController::class, 'update'])->name('update');
        Route::delete('destroy/{id}', [DoctorController::class, 'destroy'])->name('destroy');
        Route::post('store/schedule', [DoctorController::class, 'storeSchedule'])->name('storeSchedule');
        Route::post('ckeditor/upload/image', [DoctorController::class, 'uploadImage'])->name('ckeditorUploadImage');
    });
});

Route::prefix('doctor-leaves')->group(function () {
    Route::name('doctor-leaves.')->group(function () {
        Route::get('index', [DoctorLeaveController::class, 'index'])->name('index');
        Route::get('create', [DoctorLeaveController::class, 'create'])->name('create');
        Route::post('store', [DoctorLeaveController::class, 'store'])->name('store');
        Route::get('edit/{id}', [DoctorLeaveController::class, 'edit'])->name('edit');
        Route::patch('update/{id}', [DoctorLeaveController::class, 'update'])->name('update');
        Route::delete('destroy/{id}', [DoctorLeaveController::class, 'destroy'])->name('destroy');
    });
});

Route::prefix('articles')->group(function () {
    Route::name('articles.')->group(function () {
        Route::get('index', [ArticleController::class, 'index'])->name('index');
        Route::get('create', [ArticleController::class, 'create'])->name('create');
        Route::post('store', [ArticleController::class, 'store'])->name('store');
        Route::get('edit/{id}', [ArticleController::class, 'edit'])->name('edit');
        Route::patch('update/{id}', [ArticleController::class, 'update'])->name('update');
        Route::delete('destroy/{id}', [ArticleController::class, 'destroy'])->name('destroy');
        Route::post('ckeditor/upload/image', [ArticleController::class, 'uploadImage'])->name('ckeditorUploadImage');
    });
});

Route::prefix('partners')->group(function () {
    Route::name('partners.')->group(function () {
        Route::get('index', [PartnerController::class, 'index'])->name('index');
        Route::get('create', [PartnerController::class, 'create'])->name('create');
        Route::post('store', [PartnerController::class, 'store'])->name('store');
        Route::get('edit/{id}', [PartnerController::class, 'edit'])->name('edit');
        Route::patch('update/{id}', [PartnerController::class, 'update'])->name('update');
        Route::delete('destroy/{id}', [PartnerController::class, 'destroy'])->name('destroy');
    });
});

Route::prefix('promotions')->group(function () {
    Route::name('promotions.')->group(function () {
        Route::get('index', [PromotionController::class, 'index'])->name('index');
        Route::get('create', [PromotionController::class, 'create'])->name('create');
        Route::post('store', [PromotionController::class, 'store'])->name('store');
        Route::get('edit/{id}', [PromotionController::class, 'edit'])->name('edit');
        Route::patch('update/{id}', [PromotionController::class, 'update'])->name('update');
        Route::delete('destroy/{id}', [PromotionController::class, 'destroy'])->name('destroy');
        Route::post('ckeditor/upload/image', [PromotionController::class, 'uploadImage'])->name('ckeditorUploadImage');
    });
});

Route::prefix('medical-specialties')->group(function () {
    Route::name('medical-specialties.')->group(function () {
        Route::get('index', [MedicalSpecialtyController::class, 'index'])->name('index');
        Route::get('create', [MedicalSpecialtyController::class, 'create'])->name('create');
        Route::post('store', [MedicalSpecialtyController::class, 'store'])->name('store');
        Route::get('edit/{id}', [MedicalSpecialtyController::class, 'edit'])->name('edit');
        Route::patch('update/{id}', [MedicalSpecialtyController::class, 'update'])->name('update');
        Route::delete('destroy/{id}', [MedicalSpecialtyController::class, 'destroy'])->name('destroy');
    });
});

Route::prefix('settings')->group(function () {
    Route::name('settings.')->group(function () {
        // Meta SEO
        Route::prefix('meta-seo')->group(function () {
            Route::name('meta-seo.')->group(function () {
                Route::get('index', [SettingController::class, 'listMetaSeo'])->name('index');
                Route::get('edit', [SettingController::class, 'editMetaSeo'])->name('edit');
                Route::patch('update', [SettingController::class, 'updateMetaSeo'])->name('update');
            });
        });
    });
});

Route::group(['middleware' => ['auth', 'role:superadmin|doctor|nurse']], function () {
    Route::prefix('mcu-records')->group(function () {
        Route::name('mcu-records.')->group(function () {
            Route::get('index', [McuRecordController::class, 'index'])->name('index');
            Route::get('data', [McuRecordController::class, 'getData'])->name('data');
            Route::get('create', [McuRecordController::class, 'create'])->name('create');
            Route::post('store', [McuRecordController::class, 'store'])->name('store');
            Route::post('step-one/store',  [McuRecordController::class, 'stepOneStore'])->name('step-one.store');
            Route::get('step-one/preview/{id}', [McuRecordController::class, 'stepOnePreview'])->name('step-one.preview');
            Route::post('step-two/store', [McuRecordController::class, 'stepTwoStore'])->name('step-two.store');
            Route::get('edit/{id}', [McuRecordController::class, 'edit'])->name('edit');
            Route::patch('update/{id}', [McuRecordController::class, 'update'])->name('update');
            Route::delete('destroy/{id}', [McuRecordController::class, 'destroy'])->name('destroy');
            Route::get('patient/{id}/latest', [McuRecordController::class, 'latestByPatient'])->name('patient.latest');
            Route::get('patient/{id}/history', [McuRecordController::class, 'history'])->name('patient.history');
            Route::get('patient/{id}/health', [McuRecordController::class, 'getPatientHealth'])->name('patient.health');

            Route::get('export/{id}', [McuRecordController::class, 'exportPdf'])->name('export.pdf');
            Route::get('export-excel', [McuRecordController::class, 'exportExcel'])->name('export.excel');

            Route::get('debug-counts', [\App\Http\Controllers\AdminPage\McuRecordController::class, 'debugCounts'])
                ->name('debug-counts');
        });
    });

    // MCU Package
    Route::prefix('mcu-packages')->group(function () {
        Route::name('mcu-packages.')->group(function () {
            Route::get('index', [McuPackageController::class, 'index'])->name('index');
            Route::get('data', [McuPackageController::class, 'data'])->name('data');
            Route::get('create', [McuPackageController::class, 'create'])->name('create');
            Route::post('store', [McuPackageController::class, 'store'])->name('store');
            Route::get('edit/{id}', [McuPackageController::class, 'edit'])->name('edit');
            Route::put('update{id}', [McuPackageController::class, 'update'])->name('update');
            Route::delete('destroy/{id}', [McuPackageController::class, 'destroy'])->name('destroy');
        });
    });

    // MCU Company
    Route::prefix('mcu-company')->group(function () {
        Route::name('mcu-company.')->group(function () {
            Route::get('index', [McuCompanyController::class, 'index'])->name('index');
            Route::get('data', [McuCompanyController::class, 'data'])->name('data');
            Route::get('create', [McuCompanyController::class, 'create'])->name('create');
            Route::post('store', [McuCompanyController::class, 'store'])->name('store');
            Route::get('edit/{id}', [McuCompanyController::class, 'edit'])->name('edit');
            Route::put('update/{id}', [McuCompanyController::class, 'update'])->name('update');
            Route::delete('destroy/{id}', [McuCompanyController::class, 'destroy'])->name('destroy');
        });
    });

    // MCU Suggestions
    Route::prefix('mcu-suggestions')
        ->name('mcu-suggestions.')
        ->group(function () {
            Route::get('/', [McuSuggestionTemplateController::class, 'index'])->name('index');
            Route::get('data', [McuSuggestionTemplateController::class, 'data'])->name('data');
            Route::post('store', [McuSuggestionTemplateController::class, 'store'])->name('store');
            Route::put('update/{id}', [McuSuggestionTemplateController::class, 'update'])->name('update');
            Route::delete('destroy/{id}', [McuSuggestionTemplateController::class, 'destroy'])->name('destroy');
            Route::get('search', [McuSuggestionTemplateController::class, 'search'])->name('search');
        });
});

Route::group(['middleware' => ['auth', 'role:superadmin|frontoffice']], function () {
    Route::prefix('book-appointments')->group(function () {
        Route::name('book-appointments.')->group(function () {
            Route::get('index', [BookAppointmentController::class, 'index'])->name('index');
            Route::post('{id}/update-status', [BookAppointmentController::class, 'updateStatus']);
            Route::get('edit/{id}', [BookAppointmentController::class, 'edit'])->name('edit');
            Route::patch('update/{id}', [BookAppointmentController::class, 'update'])->name('update');
            Route::post('get-medicalno', [BookAppointmentController::class, 'getMedicalNo'])->name('get-medicalno');
            Route::delete('destroy/{id}', [BookAppointmentController::class, 'destroy'])->name('destroy');
        });
    });

    Route::prefix('medinfras')->group(function () {
        Route::name('medinfras.')->group(function () {
            Route::post('send-appointment', [ApiController::class, 'sendMedinfrasAppointment'])->name('sendMedinfrasAppointment');
        });
    });
});

Route::group(['middleware' => ['auth', 'role:superadmin']], function () {
    Route::prefix('users')->group(function () {
        Route::name('users.')->group(function () {
            Route::get('index', [UserController::class, 'index'])->name('index');
            Route::get('create', [UserController::class, 'create'])->name('create');
            Route::post('store', [UserController::class, 'store'])->name('store');
            Route::get('edit/{id}', [UserController::class, 'edit'])->name('edit');
            Route::patch('update/{id}', [UserController::class, 'update'])->name('update');
            Route::delete('destroy/{id}', [UserController::class, 'destroy'])->name('destroy');
        });
    });

    Route::prefix('log-dashboard')->group(function () {
        Route::name('log-dashboard.')->group(function () {
            Route::get('/', [LogViewerController::class, 'index'])->name('index');
            Route::get('/data', [LogViewerController::class, 'data'])->name('data');
            Route::post('/clear', [LogViewerController::class, 'clear'])->name('clear');

            Route::get('/api/index', [LogViewerController::class, 'indexApiLogs'])->name('api.index');
            Route::get('/api/data', [LogViewerController::class, 'apiLogs'])->name('api.data');
        });
    });

    Route::prefix('mcu-records')->group(function () {
        Route::name('mcu-records.')->group(function () {
            Route::get('import', [McuRecordController::class, 'importPage'])
                ->name('import-page');

            Route::post('import-employees', [McuRecordController::class, 'importEmployees'])
                ->name('import-employees');
        });
    });

    Route::get('run-migrate', function () {
        try {
            $output = Artisan::call('migrate', ['--force' => true]);
            return nl2br(Artisan::output()); // agar bisa baca hasilnya
        } catch (\Exception $e) {
            return 'Error: ' . $e->getMessage();
        }
    });

    Route::get('run-rollback', function () {
        try {
            $output = Artisan::call('migrate:rollback', ['--force' => true]);
            return nl2br(Artisan::output()); // tampilkan hasil output
        } catch (\Exception $e) {
            return 'Error: ' . $e->getMessage();
        }
    });

    Route::get('artisan-clear', function () {
        try {
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
            return nl2br("✔ Config cleared\n✔ Cache cleared\n✔ Route cleared\n✔ View cleared\n✔ Config cached");
        } catch (\Exception $e) {
            return '❌ Error: ' . $e->getMessage();
        }
    });

    Route::get('artisan-clear-env', function () {
        try {
            Artisan::call('config:clear');
            return '✔ Laravel sekarang akan membaca langsung dari file .env';
        } catch (\Exception $e) {
            return '❌ Error: ' . $e->getMessage();
        }
    });

    Route::get('health/composer-compat', function () {
        $base = base_path();

        // === Konfigurasi yang bisa kamu sesuaikan lewat .env ===
        $phpCli  = env('PHP_CLI_PATH', '/usr/local/bin/php');              // path PHP CLI di server
        $cphar   = env('COMPOSER_PHAR_PATH', $base . '/composer.phar');      // lokasi composer.phar (kalau diupload)
        $workdir = env('APP_WORKING_DIR', $base);                          // direktori kerja project

        // === Info PHP runtime (SAPI web) ===
        $phpInfo = [
            'php_version' => PHP_VERSION,
            'php_major'   => PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION,
            'sapi'        => PHP_SAPI,
            'os'          => PHP_OS_FAMILY,
        ];

        // === Disable functions di SAPI web (buat indikasi aja; cron/CLI bisa beda) ===
        $disabledList = trim((string) ini_get('disable_functions'));
        $disabled = array_values(array_filter(array_map('trim', explode(',', $disabledList ?: ''))));
        $needsExec = ['proc_open', 'proc_close', 'proc_get_status', 'proc_terminate', 'exec', 'shell_exec', 'passthru', 'system'];
        $blocked   = array_values(array_intersect($needsExec, $disabled));
        $webExecAllowed = empty($blocked);

        // === Deteksi file composer.json/composer.lock & composer.phar ===
        $paths = [
            'composer_json' => $base . '/composer.json',
            'composer_lock' => $base . '/composer.lock',
            'composer_phar' => $cphar,
            'php_cli'       => $phpCli,
        ];
        $exists = [];
        foreach ($paths as $k => $p) {
            $exists[$k] = is_file($p);
        }

        // === Parse composer.json untuk php requirement & ekstensi ===
        $composerJson = null;
        $phpRequirement = null;
        $extRequires = [];
        if ($exists['composer_json']) {
            try {
                $composerJson = json_decode(file_get_contents($paths['composer_json']), true, 512, JSON_THROW_ON_ERROR);
                $req = $composerJson['require'] ?? [];
                $phpRequirement = $req['php'] ?? null;
                foreach ($req as $key => $ver) {
                    if (Str::startsWith($key, 'ext-')) {
                        $ext = substr($key, 4);
                        $extRequires[$ext] = $ver; // versi ext biasanya "*"
                    }
                }
            } catch (\Throwable $e) {
                // ignore parsing error; dilaporkan di output
            }
        }

        // === Cek ekstensi yang wajib ada ===
        $extMissing = [];
        foreach ($extRequires as $ext => $verSpec) {
            if (!extension_loaded($ext)) {
                $extMissing[] = $ext;
            }
        }

        // === Evaluasi sederhana constraint PHP (naif tapi praktis) ===
        // Mendukung pola umum: ">=8.1", "^8.2", "~8.1", "8.1.*", ">=8.1 <8.4", "^8.1|^8.2"
        $phpVersionOk = true;
        $phpConstraintExplain = null;
        if ($phpRequirement) {
            $phpConstraintExplain = $phpRequirement;

            $passesOne = false;
            foreach (preg_split('/\s*\|\|\s*/', $phpRequirement) as $alt) {
                $alt = trim($alt);
                if ($alt === '') continue;

                // Pecah rentang AND
                $ands = preg_split('/\s+/', $alt);
                $ok = true;
                foreach ($ands as $seg) {
                    $seg = trim($seg);
                    if ($seg === '') continue;

                    // ^X.Y  → >=X.Y.0 and <(X+1).0.0
                    if ($seg[0] === '^') {
                        $v = substr($seg, 1);
                        [$maj, $min] = array_pad(explode('.', $v, 3), 2, '0');
                        $lower = $maj . '.' . $min . '.0';
                        $upper = ((int)$maj + 1) . '.0.0';
                        $ok = $ok && version_compare(PHP_VERSION, $lower, '>=')
                            && version_compare(PHP_VERSION, $upper, '<');
                        continue;
                    }

                    // ~X.Y  → >=X.Y.0 and <X.(Y+1).0
                    if ($seg[0] === '~') {
                        $v = substr($seg, 1);
                        [$maj, $min] = array_pad(explode('.', $v, 3), 2, '0');
                        $lower = $maj . '.' . $min . '.0';
                        $upper = $maj . '.' . ((int)$min + 1) . '.0';
                        $ok = $ok && version_compare(PHP_VERSION, $lower, '>=')
                            && version_compare(PHP_VERSION, $upper, '<');
                        continue;
                    }

                    // 8.1.* → >=8.1.0 and <8.2.0
                    if (str_ends_with($seg, '.*')) {
                        $v = substr($seg, 0, -2);
                        [$maj, $min] = array_pad(explode('.', $v, 3), 2, '0');
                        $lower = $maj . '.' . $min . '.0';
                        $upper = $maj . '.' . ((int)$min + 1) . '.0';
                        $ok = $ok && version_compare(PHP_VERSION, $lower, '>=')
                            && version_compare(PHP_VERSION, $upper, '<');
                        continue;
                    }

                    // Operator langsung: >=, >, <=, <, == (atau =)
                    if (preg_match('/^(>=|<=|>|<|==|=)\s*([\d\.]+)/', $seg, $m)) {
                        $op = $m[1] === '=' ? '==' : $m[1];
                        $ver = $m[2];
                        $ok = $ok && version_compare(PHP_VERSION, $ver, $op);
                        continue;
                    }

                    // Versi langsung "8.2" → ==8.2.*
                    if (preg_match('/^\d+\.\d+(\.\d+)?$/', $seg)) {
                        $v = $seg;
                        // treat as >=v and < next minor
                        [$maj, $min] = array_pad(explode('.', $v, 3), 2, '0');
                        $lower = $maj . '.' . $min . '.0';
                        $upper = $maj . '.' . ((int)$min + 1) . '.0';
                        $ok = $ok && version_compare(PHP_VERSION, $lower, '>=')
                            && version_compare(PHP_VERSION, $upper, '<');
                        continue;
                    }

                    // Jika pattern tidak dikenali, jangan menggagalkan—biarkan manual check
                    $ok = $ok && true;
                }

                if ($ok) {
                    $passesOne = true;
                    break;
                }
            }
            $phpVersionOk = $passesOne;
        }

        // === (Opsional) Uji composer via CLI kalau fungsi eksekusi web tidak diblok & file ada ===
        $composerCli = null;
        $composerCliError = null;
        if ($exists['php_cli'] && $exists['composer_phar'] && function_exists('proc_open') && !in_array('proc_open', $blocked)) {
            try {
                $cmd = "{$phpCli} {$cphar} --version";
                // pakai Symfony Process kalau tersedia di Laravel
                if (class_exists(Process::class)) {
                    $proc = Process::fromShellCommandline($cmd, $workdir, null, null, 20);
                    $proc->run();
                    if ($proc->isSuccessful()) {
                        $composerCli = trim($proc->getOutput() ?: $proc->getErrorOutput());
                    } else {
                        $composerCliError = trim($proc->getErrorOutput() ?: 'Composer command failed.');
                    }
                } else {
                    // fallback proc_open
                    $descriptor = [1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
                    $process = proc_open($cmd, $descriptor, $pipes, $workdir);
                    if (is_resource($process)) {
                        $out = stream_get_contents($pipes[1]);
                        fclose($pipes[1]);
                        $err = stream_get_contents($pipes[2]);
                        fclose($pipes[2]);
                        $code = proc_close($process);
                        if ($code === 0) $composerCli = trim($out ?: $err);
                        else $composerCliError = trim($err ?: 'Composer command failed with code ' . $code);
                    } else {
                        $composerCliError = 'proc_open failed to start process.';
                    }
                }
            } catch (\Throwable $e) {
                $composerCliError = $e->getMessage();
            }
        }

        // === Rangkuman status
        $ok = true;
        $problems = [];

        if ($phpRequirement && !$phpVersionOk) {
            $ok = false;
            $problems[] = 'PHP version does not satisfy composer.json require "php": ' . $phpRequirement . ' (current: ' . PHP_VERSION . ')';
        }
        if (!empty($extMissing)) {
            $ok = false;
            $problems[] = 'Missing required PHP extensions: ' . implode(', ', $extMissing);
        }
        if (!$exists['composer_json']) {
            $ok = false;
            $problems[] = 'composer.json not found';
        }
        if (!$exists['php_cli']) {
            $problems[] = 'PHP CLI path not found: ' . $phpCli;
        }
        if (!$exists['composer_phar']) {
            $problems[] = 'composer.phar not found at: ' . $cphar . ' (upload this if you want to run Composer via cron)';
        }
        if (!$webExecAllowed) {
            $problems[] = 'One or more exec functions are disabled in web SAPI: ' . implode(', ', $blocked) . ' (cron/CLI may still work).';
        }

        return response()->json([
            'ok' => $ok,
            'summary' => $ok ? 'Composer environment looks compatible with this PHP runtime.' : 'There are issues to fix.',
            'php' => $phpInfo,
            'requires' => [
                'php_constraint' => $phpRequirement,
                'extensions_required' => array_keys($extRequires),
                'extensions_missing' => $extMissing,
            ],
            'web_exec' => [
                'disabled_functions' => $blocked,
                'note' => 'If these are disabled only on web SAPI, running Composer via cron/CLI can still work.',
            ],
            'paths' => [
                'php_cli' => $paths['php_cli'],
                'composer_phar' => $paths['composer_phar'],
                'composer_json' => $paths['composer_json'],
                'composer_lock' => $paths['composer_lock'],
                'exists' => $exists,
            ],
            'composer_cli_probe' => [
                'version_output' => $composerCli,
                'error' => $composerCliError,
                'hint' => 'If version is shown, you can run Composer via cron using this PHP CLI.',
            ],
            'cron_example' => sprintf(
                '%s %s install --working-dir=%s --no-dev --prefer-dist --optimize-autoloader --no-interaction --no-progress >> %s/storage/logs/composer-cron.log 2>&1',
                $phpCli,
                $cphar,
                $workdir,
                $workdir
            ),
        ]);
    });

    Route::get('composer', [ComposerController::class, 'index'])->name('composer.index');
    Route::post('composer/run', [ComposerController::class, 'run'])->name('composer.run');
    Route::get('composer/log', [ComposerController::class, 'log'])->name('composer.log');
});

// Change Password
Route::group(['middleware' => ['auth', 'role:superadmin|frontoffice|marketing']], function () {
    Route::get('users/change-password', [ProfileController::class, 'showChangePassword'])->name('users.changePassword');
    Route::patch('users/update-password', [ProfileController::class, 'updatePassword'])->name('users.updatePassword');
});
