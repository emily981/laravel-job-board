<x-layout :title="$pageTitle">
<h2> blog<h2>
    @foreach ($posts as $post )
        <h1 class="text-2xl">{{ $post['title'] }}</h1>
         <p >{{ $post['auther'] }}</p>
        <p class="text-1xl">{{ $post['body'] }}</p>
          
    @endforeach
    {{ $posts->links() }}
</x-layout>