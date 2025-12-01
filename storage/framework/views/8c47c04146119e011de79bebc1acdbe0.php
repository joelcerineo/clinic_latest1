<div>
    <!--[if BLOCK]><![endif]--><?php if($showModal): ?>
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/70" x-data="{}">
            
            <div class="bg-white rounded-lg shadow-xl w-full max-w-7xl mx-auto m-8">
                <!-- Modal Content -->
                <div class="flex flex-col max-h-[90vh]">
                    
                    <!-- Stepper Header -->
                    <div class="bg-white rounded-t-lg p-6 shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4 <?php echo e($currentStep == 1 ? 'text-[#0086da]' : 'text-gray-500'); ?>">
                                <span class="flex items-center justify-center h-8 w-8 rounded-full border-2 <?php echo e($currentStep == 1 ? 'border-[#0086da]' : 'border-gray-500'); ?> text-sm font-bold">1</span>
                                <span class="text-lg font-semibold">Basic Information</span>
                            </div>
                            <div class="flex-1 h-px bg-gray-300 mx-8"></div>
                            <div class="flex items-center gap-4 <?php echo e($currentStep == 2 ? 'text-[#0086da]' : 'text-gray-500'); ?>">
                                <span class="flex items-center justify-center h-8 w-8 rounded-full border-2 <?php echo e($currentStep == 2 ? 'border-blue-600' : 'border-gray-500'); ?> text-sm font-bold">2</span>
                                <span class="text-lg font-semibold">Health History</span>
                            </div>
                            <div class="flex-1 h-px bg-gray-300 mx-8"></div>
                            <div class="flex items-center gap-4 <?php echo e($currentStep == 3 ? 'text-[#0086da]' : 'text-gray-500'); ?>">
                                <span class="flex items-center justify-center h-8 w-8 rounded-full border-2 <?php echo e($currentStep == 3 ? 'border-blue-600' : 'border-gray-500'); ?> text-sm font-bold">3</span>
                                <span class="text-lg font-semibold">Dental Chart</span>
                            </div>
                            <div class="flex-1 h-px bg-gray-300 mx-8"></div>
                            <div class="flex items-center gap-4 <?php echo e($currentStep == 4 ? 'text-[#0086da]' : 'text-gray-500'); ?>">
                                <span class="flex items-center justify-center h-8 w-8 rounded-full border-2 <?php echo e($currentStep == 4 ? 'border-blue-600' : 'border-gray-500'); ?> text-sm font-bold">4</span>
                                <span class="text-lg font-semibold">Treatment Record</span>
                            </div>
                        </div>
                    </div>

                    <!-- Scrollable Form Area -->
                    <div class="p-8 overflow-y-auto">
                        <!-- Step 1: Basic Information -->
                        <div <?php if($currentStep != 1): ?> hidden <?php endif; ?>>
                            
                            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('PatientFormController.basic-info', ['data' => $basicInfoData]);

$__html = app('livewire')->mount($__name, $__params, 'basic-info', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                        </div>

                        <div <?php if($currentStep != 2): ?> hidden <?php endif; ?>>
                             
                             <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('PatientFormController.health-history', ['data' => $healthHistoryData,'gender' => $basicInfoData['gender'] ?? null]);

$__html = app('livewire')->mount($__name, $__params, 'health-history', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                        </div>

                        <!-- Step 3: Dental Chart (Placeholder) -->
                        <!--[if BLOCK]><![endif]--><?php if($currentStep == 3): ?>
                             <p>Dental Chart will go here...</p>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        
                        <!-- Step 4: Treatment Record (Placeholder) -->
                        <!--[if BLOCK]><![endif]--><?php if($currentStep == 4): ?>
                             <p>Treatment Record will go here...</p>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <!-- Footer / Buttons -->
                    <div class="bg-white rounded-b-lg p-6 flex justify-end items-center gap-4 shadow-[inset_0_4px_6px_-2px_rgba(0,0,0,0.1)]">                        
                        <button wire:click="closeModal" type="button" class="active:outline-2 active:outline-offset-3 active:outline-dashed active:outline-black px-6 py-2.5 rounded-lg text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50">
                            Cancel
                        </button>
                        
                        <!--[if BLOCK]><![endif]--><?php if($currentStep > 1): ?>
                            <button wire:click="previousStep" type="button" class="active:outline-2 active:outline-offset-3 active:outline-dashed active:outline-black focus:outline-black px-6 py-2.5 rounded-lg text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50">
                                Back
                            </button>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                        <!--[if BLOCK]><![endif]--><?php if($currentStep == 1): ?>
                            <button wire:click="nextStep" type="button" class="active:outline-2 active:outline-offset-3 active:outline-dashed active:outline-black px-6 py-2.5 rounded-lg text-sm font-medium text-white bg-[#0086da] hover:bg-blue-500">
                                Next
                            </button>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        
                         <!--[if BLOCK]><![endif]--><?php if($currentStep == 2): ?> 
                            <button wire:click="save" type="button" class="active:outline-2 active:outline-offset-3 active:outline-dashed active:outline-black px-6 py-2.5 rounded-lg text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                                Save Patient
                            </button>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
</div><?php /**PATH C:\xampp\htdocs\CLINIC1\resources\views/livewire/PatientFormViews/patient-form-modal.blade.php ENDPATH**/ ?>