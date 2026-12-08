@props(['content'])
<section id="process" aria-labelledby="process-heading">
  <div class="wrap">
    <h2 id="process-heading">How a job runs</h2>
    <p class="lead">Times depend on the size of the job and board availability. Your quote gives the dates for your job.</p>
    <table class="process-table">
      @foreach ($content->lead_times as $row)
      <tr>
        <td>{{ $row['label'] }}</td>
        <td>{{ $row['duration'] }}</td>
      </tr>
      @endforeach
    </table>
  </div>
</section>
