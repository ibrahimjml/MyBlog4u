<x-report-modal
  :id="$id"
  :action="route('comment.report', $comment->id)"
  title="What is wrong with this comment?"
  :reasons="\App\Enums\ReportReason::commentReasons()"
/>
