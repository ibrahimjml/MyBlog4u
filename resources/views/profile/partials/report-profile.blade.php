<x-report-modal
  id="reportprofilemodel"
  :action="route('profile.report', $user->username)"
  :title="'What is wrong with @' . $user->username . '?'"
  :reasons="\App\Enums\ReportReason::profileReasons()"
/>
