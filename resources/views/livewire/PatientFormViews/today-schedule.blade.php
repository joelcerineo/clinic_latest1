<div>
    {{-- 1. THE SCHEDULE LIST SECTION --}}
    <div class="flex items-center justify-between p-3">
        <h1 class="text-2xl font-semibold text-gray-800">Today's Schedule</h1>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0086da" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock"><path d="M12 6v6l4 2"/><circle cx="12" cy="12" r="10"/></svg>
    </div>
    
    <div class="space-y-3 p-4 h-96 overflow-y-auto scrollbar-thin scrollbar-thumb-rounded-full scrollbar-track-[#ccebff] scrollbar-thumb-[#0086da] scrollbar-color-[#0086da] ">
        
        {{-- ITEM 1 --}}
        <div wire:click="viewAppointment(1)" class="bg-[#ccebff] p-3 rounded-lg cursor-pointer hover:bg-blue-200 transition duration-150">
            <div class="flex items-center justify-between">
                <div class="flex-1 mr-4">
                    <h2 class="text-lg font-semibold text-gray-900">Ace Morada</h2>
                    <p class="text-sm font-medium text-gray-700">Cleaning</p>
                </div>
                <p class="flex-shrink-0 text-md font-semibold text-[#0086da] bg-white border border-[#0086da] px-3 py-1 rounded-lg w-20 text-center">9:00</p>
            </div>
        </div>

        {{-- ITEM 2 --}}
        <div wire:click="viewAppointment(2)" class="bg-[#ccebff] p-3 rounded-lg cursor-pointer hover:bg-blue-200 transition duration-150">
            <div class="flex items-center justify-between">
                <div class="flex-1 mr-4">
                    <h2 class="text-lg font-semibold text-gray-900">Jhon Stephen Nicolas </h2>
                    <p class="text-sm font-medium text-gray-700">Cleaning</p>
                </div>
                <p class="flex-shrink-0 text-md font-semibold text-[#0086da] bg-white border border-[#0086da] px-3 py-1 rounded-lg w-20 text-center">10:00</p>
            </div>
        </div>

        {{-- ITEM 3 --}}
        <div wire:click="viewAppointment(3)" class="bg-[#ccebff] p-3 rounded-lg cursor-pointer hover:bg-blue-200 transition duration-150">
            <div class="flex items-center justify-between">
                <div class="flex-1 mr-4">
                    <h2 class="text-lg font-semibold text-gray-900">Clarenz Luigi</h2>
                    <p class="text-sm font-medium text-gray-700">Cleaning</p>
                </div>
                <p class="flex-shrink-0 text-md font-semibold text-[#0086da] bg-white border border-[#0086da] px-3 py-1 rounded-lg w-20 text-center">11:00</p>
            </div>
        </div>
    </div>


    {{-- 2. THE MODAL (Only renders when $showAppointmentModal is true) --}}
    @if($showAppointmentModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="relative bg-white rounded-lg shadow-xl w-full max-w-4xl mx-4 z-10 overflow-hidden">
            <div class="px-6 py-4 flex items-center justify-between bg-white border-b">
                <h3 class="text-2xl font-semibold text-gray-900 ">{{ $isViewing ? 'Appointment Details' : 'Book Appointment' }}</h3>
                <button class="active:outline-2 active:outline-offset-3 active:outline-dashed active:outline-black text-[#0086da] text-5xl flex items-center justify-center px-3 py-1 rounded-full hover:bg-[#e6f4ff] transition" wire:click="closeAppointmentModal" aria-label="Close">×</button>
            </div>

            <form class="p-6 overflow-y-auto" style="max-height: 80vh;" wire:submit.prevent="saveAppointment">
                
                {{-- DATE & TIME (Read-only) --}}
                <div class="mb-4 bg-gray-100 rounded-lg p-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date</label>
                            <input type="text" value="{{ \Carbon\Carbon::parse($selectedDate)->format('F j, Y') }}" class="w-full border-0 bg-transparent p-0 text-lg font-bold text-gray-900" readonly />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Start Time</label>
                            <input type="text" value="{{ $selectedTime }}" class="w-full border-0 bg-transparent p-0 text-lg font-bold text-gray-900" readonly />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">End Time</label>
                            <input wire:model="endTime" type="text" class="w-full border-0 bg-transparent p-0 text-lg font-bold text-gray-900" readonly placeholder="--:-- --" />
                        </div>
                    </div>
                </div>

                {{-- NAME FIELDS --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-lg font-medium text-gray-700 mb-2">First Name</label>
                        <input wire:model="firstName" type="text" class="w-full border rounded px-4 py-3 text-base" />
                    </div>
                    <div>
                        <label class="block text-lg font-medium text-gray-700 mb-2">Last Name</label>
                        <input wire:model="lastName" type="text" class="w-full border rounded px-4 py-3 text-base" />
                    </div>
                    <div>
                        <label class="block text-lg font-medium text-gray-700 mb-2">Contact</label>
                        <input wire:model="contactNumber" type="text" class="w-full border rounded px-4 py-3 text-base" />
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" wire:click="closeAppointmentModal" class="px-5 py-3 rounded bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold">
                        Close
                    </button>
                    <button type="submit" class="px-5 py-3 rounded bg-[#0086da] text-white text-lg">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>