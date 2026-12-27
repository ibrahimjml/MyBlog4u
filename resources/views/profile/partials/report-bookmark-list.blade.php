<x-report-modal
  id="report-bookmark-list-modal"
  :action="route('bookmark-list.report', $list->list_id)"
  :title="'What is wrong with ' . $list->name . '?'"
  :reasons="\App\Enums\ReportReason::listReasons()"
/>
