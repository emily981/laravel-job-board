<div>
   <h1>Job Board</h1>
   <h3>my name is:{{$name}}</h3>
   @foreach ($jobs as $job)
   <div>{{$job['tittle'] }} {{$job['sallary']}}</div>
   @endforeach
</div>
