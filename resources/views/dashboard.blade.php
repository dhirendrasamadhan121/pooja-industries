<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Grid Container -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">


                <!-- Card 1: Total Users -->
                <a href="{{ route('contact-messages') }}">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 flex items-center">
                            <div class="p-3 rounded-full bg-blue-500 text-white mr-4">
                                <!-- User Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" 
                                    class="h-8 w-8 text-green-600" 
                                    fill="none" 
                                    viewBox="0 0 24 24" 
                                    stroke="currentColor">
                                    <path stroke-linecap="round" 
                                        stroke-linejoin="round" 
                                        stroke-width="2"
                                        d="M3 13h13l3 3v2h-2a2 2 0 11-4 0H9a2 2 0 11-4 0H3v-5zM16 13V9h-4V6h-2v7" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Contact Messages</p>
                                <p class="text-2xl font-bold text-gray-800">{{ $contacts->count() }}</p>
                            </div>
                        </div>
                    </div>  
                </a>
              

            

             

                 <!-- Card 2: Messages -->
                <a href="{{ route('get-quote-data') }}">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 flex items-center">
                            <div class="p-3 rounded-full bg-indigo-500 text-white mr-4">
                                <!-- Chat Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Get Quote Requests</p>
                                <p class="text-2xl font-bold text-gray-800">{{ $getquotes->count() }}</p>
                            </div>
                        </div>
                    </div>
                </a>
</x-app-layout>

