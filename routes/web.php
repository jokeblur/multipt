<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingMediaController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProjectApplicationController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectDocumentController;
use App\Http\Controllers\ProjectProgressController;
use App\Http\Controllers\ProjectTimelineController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\LogActivityMiddleware;
use App\Models\LandingMedia;
use App\Models\News;
use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

Route::get('/', function (): RedirectResponse|View {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    $projects = Project::query()
        ->where('is_public', true)
        ->orderByDesc('id')
        ->paginate(9, ['id', 'company_id', 'public_snapshot'], 'proyek')
        ->withQueryString()
        ->fragment('proyek');

    $landingMedia = LandingMedia::query()
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    $newsItems = News::query()
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->orderByDesc('published_at')
        ->orderByDesc('id')
        ->paginate(6, ['id', 'title', 'body', 'image_path', 'published_at'], 'berita')
        ->withQueryString()
        ->fragment('berita');

    return view('welcome', compact('projects', 'landingMedia', 'newsItems'));
})->name('home');

Route::get('/berita/{news}', [NewsController::class, 'show'])->name('news.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::middleware('auth')->group(function (): void {
        Route::get('/landing-media', [LandingMediaController::class, 'index'])->name('landing-media.index');
        Route::post('/landing-media/images', [LandingMediaController::class, 'storeImages'])->name('landing-media.images.store');
        Route::post('/landing-media/video', [LandingMediaController::class, 'storeVideo'])->name('landing-media.video.store');
        Route::post('/landing-media/video/chunk', [LandingMediaController::class, 'storeVideoChunk'])->name('landing-media.video.chunk');
        Route::delete('/landing-media/{landingMedia}', [LandingMediaController::class, 'destroy'])->name('landing-media.destroy');
    });
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/reports', [ReportController::class, 'index'])
        ->middleware('can:view_reports')
        ->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])
        ->middleware('can:view_reports')
        ->name('reports.export');

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])
        ->name('notifications.read-all');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])
        ->name('notifications.read');

    Route::middleware(LogActivityMiddleware::class)->group(function (): void {
        Route::resource('admin/berita', NewsController::class)
            ->except('show')
            ->parameters(['berita' => 'news'])
            ->names('news');

        Route::get('/proyek-tersedia', [ProjectApplicationController::class, 'index'])
            ->name('project-applications.index');
        Route::get('/projects/{project}/applications/create', [ProjectApplicationController::class, 'create'])
            ->name('project-applications.create');
        Route::post('/projects/{project}/applications', [ProjectApplicationController::class, 'store'])
            ->name('project-applications.store');
        Route::get('/projects/{project}/applications/{application}/download', [ProjectApplicationController::class, 'download'])
            ->scopeBindings()
            ->name('project-applications.download');
        Route::post('/projects/{project}/applications/{application}/select', [ProjectApplicationController::class, 'select'])
            ->scopeBindings()
            ->name('project-applications.select');

        Route::get('/company-profile', [CompanyProfileController::class, 'edit'])
            ->middleware('can:view_company_profile')
            ->name('company-profile.edit');
        Route::put('/company-profile', [CompanyProfileController::class, 'update'])
            ->middleware('can:edit_company_profile')
            ->name('company-profile.update');

        Route::resource('companies', CompanyController::class);
        Route::resource('users', UserController::class);
        Route::resource('projects', ProjectController::class);

        Route::get('/projects/{project}/documents', [ProjectDocumentController::class, 'index'])
            ->name('projects.documents.index');
        Route::post('/projects/{project}/documents', [ProjectDocumentController::class, 'store'])
            ->name('projects.documents.store');
        Route::get('/projects/{project}/documents/{document}/download', [ProjectDocumentController::class, 'download'])
            ->scopeBindings()
            ->name('projects.documents.download');
        Route::delete('/projects/{project}/documents/{document}', [ProjectDocumentController::class, 'destroy'])
            ->scopeBindings()
            ->name('projects.documents.destroy');

        Route::get('/projects/{project}/progress', [ProjectProgressController::class, 'index'])
            ->name('projects.progress.index');
        Route::post('/projects/{project}/progress', [ProjectProgressController::class, 'store'])
            ->name('projects.progress.store');
        Route::get('/projects/{project}/progress/{progress}/evidence', [ProjectProgressController::class, 'downloadEvidence'])
            ->scopeBindings()
            ->name('projects.progress.evidence');
        Route::post('/projects/{project}/progress/{progress}/approve', [ProjectProgressController::class, 'approve'])
            ->scopeBindings()
            ->name('projects.progress.approve');

        Route::get('/projects/{project}/timelines', [ProjectTimelineController::class, 'index'])
            ->name('projects.timelines.index');
        Route::get('/projects/{project}/timelines/create', [ProjectTimelineController::class, 'create'])
            ->name('projects.timelines.create');
        Route::post('/projects/{project}/timelines', [ProjectTimelineController::class, 'store'])
            ->name('projects.timelines.store');
        Route::get('/projects/{project}/timelines/{timeline}/edit', [ProjectTimelineController::class, 'edit'])
            ->scopeBindings()
            ->name('projects.timelines.edit');
        Route::put('/projects/{project}/timelines/{timeline}', [ProjectTimelineController::class, 'update'])
            ->scopeBindings()
            ->name('projects.timelines.update');
        Route::delete('/projects/{project}/timelines/{timeline}', [ProjectTimelineController::class, 'destroy'])
            ->scopeBindings()
            ->name('projects.timelines.destroy');
    });
});
