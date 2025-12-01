    <div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
            
            
            <section class="lg:col-span-1 bg-white p-6 rounded-lg shadow-md space-y-4 h-full">
                <div class="flex items-center justify-between">
                    <p class="font-medium text-gray-700">Today's Appointment</p>
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#0086da" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
                </div>
                <div>
                    <h1 class="text-5xl font-semibold text-gray-900"><?php echo e($todayCount); ?></h1>
                </div>
                <p class="text-gray-600">scheduled</p>
            </section>

            
            <section class="lg:col-span-1 bg-white p-6 rounded-lg shadow-md space-y-4 h-full">
                <div class="flex items-center justify-between">
                    <p class="font-medium text-gray-700">Treatments Completed</p>
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#0086da" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-check"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/></svg>
                </div>
                <div>
                    <h1 class="text-5xl font-semibold text-gray-900"><?php echo e($completedCount); ?></h1>
                </div>
                <p class="text-gray-600">total completed treatments</p>
            </section>

            
            <section class="lg:col-span-1 bg-[#0086da] text-white rounded-lg shadow-md p-6 flex flex-col justify-center items-center text-center h-full">
                <div class="text-2xl font-medium">Calendar</div>
                <div id="realtime-time" class="text-6xl lg:text-7xl font-extrabold my-2">Loading...</div>
                <div id="realtime-date" class="text-xl lg:text-2xl font-medium"></div>
            </section>

            
            <section class="lg:col-span-2 bg-white rounded-lg shadow-md flex flex-col">
                <div class="flex items-center justify-between p-3">
                    <h1 class="text-2xl font-semibold text-gray-800"><?php echo e($scheduleLabel); ?></h1>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0086da" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock"><path d="M12 6v6l4 2"/><circle cx="12" cy="12" r="10"/></svg>
                </div>
                
                <div class="space-y-3 p-4 h-96 overflow-y-auto scrollbar-thin scrollbar-thumb-rounded-full scrollbar-track-[#ccebff] scrollbar-thumb-[#0086da] scrollbar-color-[#0086da]">
                    
                    <!--[if BLOCK]><![endif]--><?php if(count($todayAppointments) > 0): ?>
                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $todayAppointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div wire:click="viewAppointment(<?php echo e($app->id); ?>)" class="bg-[#ccebff] p-3 rounded-lg cursor-pointer hover:bg-blue-200 transition duration-150">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1 mr-4">
                                        <h2 class="text-lg font-semibold text-gray-900 uppercase"><?php echo e($app->first_name); ?> <?php echo e($app->last_name); ?></h2>
                                        <p class="text-sm font-medium text-gray-700">
                                            <?php echo e($app->service_name); ?>

                                        </p>
                                    </div>
                                    <div class="text-right min-w-[140px]"> 
                                        
                                        
                                        <div class="text-sm font-bold text-[#0086da] bg-white border border-[#0086da] px-3 py-1 rounded-lg whitespace-nowrap w-fit ml-auto">
                                            <?php echo e(\Carbon\Carbon::parse($app->appointment_date)->format('M d, h:i A')); ?>

                                        </div>

                                        
                                        <div class="mt-1">
                                            <span class="text-xs font-bold 
                                                <?php if($app->status == 'Completed'): ?> text-green-600 
                                                <?php elseif($app->status == 'Cancelled'): ?> text-red-600 
                                                <?php elseif($app->status == 'Ongoing'): ?> text-yellow-600 
                                                <?php else: ?> text-gray-500 <?php endif; ?>">
                                                <?php echo e($app->status); ?>

                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                    <?php else: ?>
                        <div class="flex flex-col items-center justify-center h-full text-gray-500">
                            <p>No appointments found.</p>
                        </div>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                </div>
            </section>

            
            <section class="lg:col-span-1 relative flex flex-col bg-gray-100 rounded-lg shadow-md">
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('notes');

$__html = app('livewire')->mount($__name, $__params, 'lw-1850674185-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
            </section>



        
        <!--[if BLOCK]><![endif]--><?php if($showAppointmentModal): ?>
            <div class="fixed inset-0 z-50 flex items-center justify-center">
                <div class="absolute inset-0 bg-black opacity-60"></div>
                <div class="relative bg-white rounded-lg shadow-xl w-full max-w-4xl mx-4 z-10 overflow-hidden">
                    <div class="px-6 py-4 flex items-center justify-between bg-white border-b">
                        <h3 class="text-2xl font-semibold text-gray-900 ">Appointment Details</h3>
                        <button class="active:outline-2 active:outline-offset-3 active:outline-dashed active:outline-black text-[#0086da] text-5xl flex items-center justify-center px-3 py-1 rounded-full hover:bg-[#e6f4ff] transition" wire:click="closeAppointmentModal" aria-label="Close">×</button>
                    </div>

                    <div class="p-6 overflow-y-auto" style="max-height: 80vh;">
                        
                        <div class="mb-4 bg-gray-100 rounded-lg p-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Date</label>
                                    <input type="text" value="<?php echo e(\Carbon\Carbon::parse($selectedDate)->format('F j, Y')); ?>" class="w-full border-0 bg-transparent p-0 text-lg font-bold text-gray-900" readonly />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Start Time</label>
                                    <input type="text" value="<?php echo e($selectedTime); ?>" class="w-full border-0 bg-transparent p-0 text-lg font-bold text-gray-900" readonly />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">End Time</label>
                                    <input type="text" value="<?php echo e($endTime); ?>" class="w-full border-0 bg-transparent p-0 text-lg font-bold text-gray-900" readonly />
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <label class="block text-lg font-medium text-gray-700 mb-2">First Name</label>
                                <input wire:model="firstName" type="text" class="w-full border rounded px-4 py-3 text-base" readonly/>
                            </div>
                            <div>
                                <label class="block text-lg font-medium text-gray-700 mb-2">Middle Name</label>
                                <input wire:model="middleName" type="text" class="w-full border rounded px-4 py-3 text-base" readonly/>
                            </div>
                            <div>
                                <label class="block text-lg font-medium text-gray-700 mb-2">Last Name</label>
                                <input wire:model="lastName" type="text" class="w-full border rounded px-4 py-3 text-base" readonly/>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-lg font-medium text-gray-700 mb-2">Contact Number</label>
                            <input wire:model="contactNumber" type="text" class="w-full border rounded px-4 py-3 text-base" readonly/>
                        </div>

                        <div class="mb-4">
                            <label class="block text-lg font-medium text-gray-700 mb-2">Service</label>
                            <select wire:model="selectedService" class="w-full border rounded px-4 py-3 text-base bg-white" disabled>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $servicesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($service->id); ?>">
                                        <?php echo e($service->service_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                        </div>

                        <div class="flex justify-end gap-3 mt-6">
                            <!--[if BLOCK]><![endif]--><?php if(!in_array($appointmentStatus, ['Cancelled', 'Completed'])): ?>
                                <button type="button" wire:click="updateStatus('Cancelled')" wire:confirm="Cancel this appointment?" class="px-5 py-3 rounded bg-red-100 hover:bg-red-200 text-red-700 font-semibold mr-auto">
                                    Cancel Appointment
                                </button>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                            <button type="button" wire:click="closeAppointmentModal" class="px-5 py-3 rounded bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold">Close</button>

                            <!--[if BLOCK]><![endif]--><?php if($appointmentStatus === 'Scheduled'): ?>
                                <button type="button" wire:click="updateStatus('Ongoing')" class="px-5 py-3 rounded bg-blue-600 hover:bg-blue-700 text-white font-semibold">
                                    Mark as Ongoing
                                </button>
                            <?php elseif($appointmentStatus === 'Ongoing'): ?>
                                <button type="button" wire:click="updateStatus('Completed')" class="px-5 py-3 rounded bg-green-600 hover:bg-green-700 text-white font-semibold">
                                    Mark as Completed
                                </button>
                            <?php elseif($appointmentStatus === 'Completed'): ?>
                                <span class="px-5 py-3 rounded bg-green-100 text-green-800 font-bold border border-green-200">Completed</span>
                            <?php elseif($appointmentStatus === 'Cancelled'): ?>
                                <span class="px-5 py-3 rounded bg-red-100 text-red-800 font-bold border border-red-200">Cancelled</span>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </div><?php /**PATH C:\xampp\htdocs\CLINIC1\resources\views/livewire/today-schedule.blade.php ENDPATH**/ ?>