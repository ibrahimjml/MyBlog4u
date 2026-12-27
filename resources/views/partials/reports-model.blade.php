<x-report-modal
  id="reportsmodel"
  :action="route('post.report', $post->id)"
  title="What is wrong with this post?"
  :reasons="$reasons"
/>
