<x-layout>
    <x-slot:heading>
        Jobs Listing
    </x-slot:heading>
    <h2>{{$job->title}}</h2>
    <p>
        This jobs pays {{$job->salary}} per year
    </p>
    <p class = "mt-6">
        <a href="/jobs/{{$job->id}}/edit">Edit Job</a>
    </p>
</x-layout>
