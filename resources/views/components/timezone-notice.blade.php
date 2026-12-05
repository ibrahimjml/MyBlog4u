<p class="mt-2 font-mono text-[11px] text-muted-foreground">
  <small>
  Using your local timezone:
  <b class="font-semibold text-foreground" data-timezone-name>{{ config('app.timezone') }}</b>.
  Current time:
  <b class="font-semibold text-foreground" data-timezone-now>{{ now()->format('g:i A \o\n F j, Y') }}</b>.
 </small>
  <small>The post stays private until then and can be scheduled up to <b class="font-semibold text-foreground">{{ config('posts.max_schedule_days', 30) }}</b> days ahead.</small>
 </p>
