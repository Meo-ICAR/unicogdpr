<?php

namespace App\Providers;

use App\Contracts\ImapConnector;
use App\Listeners\StoreSocialiteProfile;
use App\Mail\Transport\MsGraphTransport;
use App\Models\Audit;
use App\Models\AuditChecklistEvaluation;
use App\Models\Branch;
use App\Models\ClientController;
use App\Models\Clienti;
use App\Models\Company;
use App\Models\ComplaintRegistry;
use App\Models\Document;
use App\Models\Employee;
use App\Models\ExternalProcessor;
use App\Models\Fornitore;
use App\Models\ProcessingActivity;
use App\Models\SoftwareApplication;
use App\Models\TrainingCourse;
use App\Models\TrainingRecord;
use App\Models\Website;
use App\Services\Mail\GraphDelegatedAuth;
use App\Services\Mail\ImapConnectionFactory;
use DutchCodingCompany\FilamentSocialite\Events\Login as SocialiteLogin;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;
use SocialiteProviders\Google\GoogleExtendSocialite;
use SocialiteProviders\Manager\SocialiteWasCalled;
use SocialiteProviders\Microsoft\MicrosoftExtendSocialite;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ImapConnector::class, ImapConnectionFactory::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Relation::morphMap([
            'audit' => Audit::class,
            'audit_checklist_evaluation' => AuditChecklistEvaluation::class,
            'branch' => Branch::class,
            'client_controller' => ClientController::class,
            'cliente' => Clienti::class,
            'company' => Company::class,
            'complaint' => ComplaintRegistry::class,
            'document' => Document::class,
            'employee' => Employee::class,
            'external_processor' => ExternalProcessor::class,
            'fornitore' => Fornitore::class,
            'processing_activity' => ProcessingActivity::class,
            'software_application' => SoftwareApplication::class,
            'training_course' => TrainingCourse::class,
            'training_record' => TrainingRecord::class,
            'website' => Website::class,
        ]);

        Mail::extend('msgraph', fn (): MsGraphTransport => new MsGraphTransport(
            (array) config('services.msgraph'),
            config('services.msgraph.mode') === 'application' ? null : app(GraphDelegatedAuth::class),
        ));
        $this->app->bind(GraphDelegatedAuth::class, fn (): GraphDelegatedAuth => new GraphDelegatedAuth((array) config('services.msgraph')));

        Event::listen(SocialiteLogin::class, StoreSocialiteProfile::class);

        Event::listen(
            SocialiteWasCalled::class,
            [MicrosoftExtendSocialite::class, 'handle']
        );
        Event::listen(
            SocialiteWasCalled::class,
            [GoogleExtendSocialite::class, 'handle']
        );
    }
}
