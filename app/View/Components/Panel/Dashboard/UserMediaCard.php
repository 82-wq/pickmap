<?php

namespace App\View\Components\Panel\Dashboard;

use App\Models\User;
use Illuminate\View\Component;
use function request;
use function view;

class UserMediaCard extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $res = User::Filter(request())->withCount([
            'userIdentityMedias'           => function ($q) {
                $q->where('status', 'pending');
            },
            'educations'                   => function ($q) {
                $q->where('status', 'pending');
            },
            'educationsMedia'              => function ($q) {
                $q->where('user_medias.status', 'pending');
            },
            'workExperiencesScenario'      => function ($q) {
                $q->where('status', 'pending')->orWhere('user_draft_status', 'pending');
            },
            'workExperiencesScenarioMedia' => function ($q) {
                $q->where('user_medias.status', 'pending');
            },
            'languageCertificates'         => function ($q) {
                $q->where('status', 'pending');
            },
            'languageCertificatesMedia'    => function ($q) {
                $q->where('user_medias.status', 'pending');
            },
        ])->get();


        $res = [
            'user_identity_count'                   => $res->whereIn("auth_status", ['pending', 'edited'])->count(),
            'user_identity_medias_count'            => $res->sum('user_identity_medias_count'),
            'educations_count'                      => $res->sum('educations_count'),
            'educations_media_count'                => $res->sum('educations_media_count'),
            'work_experiences_scenario_count'       => $res->sum('work_experiences_scenario_count'),
            'work_experiences_scenario_media_count' => $res->sum('work_experiences_scenario_media_count'),
            'language_certificates_count'           => $res->sum('language_certificates_count'),
            'language_certificates_media_count'     => $res->sum('language_certificates_media_count'),
        ];


        return view('panel.dashboard.user-media-card',['res'=>$res]);
    }
}
