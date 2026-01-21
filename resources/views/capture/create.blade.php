<x-app-layout>
    <x-slot name="title">食物识别 - NutriSage</x-slot>

    <!-- 脚本前置 -->
    <script>
        function imageUploader() {
            return {
                previewUrl: null,
                fileName: '',
                fileSize: '',
                isLoading: false,
                errorMessage: '',
                mealType: '', 
                
                handleFileSelect(event) {
                    this.errorMessage = '';
                    const file = event.target.files[0];
                    if (file) {
                        if (file.size > 10 * 1024 * 1024) {
                            this.errorMessage = '图片过大，请上传 10MB 以内的图片';
                            this.resetImage();
                            return;
                        }
                        this.previewUrl = URL.createObjectURL(file);
                        this.fileName = file.name;
                        this.fileSize = (file.size / 1024 / 1024).toFixed(2) + ' MB';
                    }
                },

                resetImage() {
                    this.previewUrl = null;
                    this.fileName = '';
                    this.fileSize = '';
                    this.errorMessage = '';
                    if (this.$refs.fileInput) {
                        this.$refs.fileInput.value = '';
                    }
                },
                
                get buttonText() {
                    if (!this.previewUrl) return '请先选择图片';
                    if (!this.mealType) return '请选择用餐类型';
                    return '开始分析';
                },

                get isReady() {
                    return this.previewUrl && this.mealType && !this.isLoading;
                },

                submitForm() {
                    if (!this.isReady) {
                        return; // 点击无反应，等待状态满足
                    }
                    this.isLoading = true;
                    this.$refs.form.submit();
                }
            }
        }
    </script>

    <!-- 外部容器 -->
    <div class="max-w-7xl mx-auto pb-4">
        
        <!-- 布局容器：保留 pb-40 确保底部空间 -->
        <div class="h-full flex flex-col items-center justify-center max-w-2xl mx-auto relative min-h-[calc(100vh-8rem)] pb-40" x-data="imageUploader()">
            
            <!-- 全屏 Loading -->
            <div x-show="isLoading" 
                 style="display: none;"
                 class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-white/90 dark:bg-black/90 backdrop-blur-sm transition-opacity">
                <div class="w-20 h-20 border-4 border-primary/30 border-t-primary rounded-full animate-spin mb-6"></div>
                <h3 class="text-xl font-black text-[#141514] dark:text-white mb-2">正在分析美食...</h3>
                <p class="text-[#757a71] text-sm">AI 正在识别热量与营养成分</p>
            </div>

            <div class="text-center mb-6 md:mb-8">
                <h2 class="text-3xl font-black text-[#141514] dark:text-white mb-2">拍一张</h2>
                <p class="text-[#757a71]">让 AI 分析您的每一餐营养</p>
            </div>

            <form x-ref="form" action="{{ route('capture.store') }}" method="POST" enctype="multipart/form-data" class="w-full relative">
                @csrf

                <!-- 图片上传区 -->
                <label class="relative w-full h-80 md:h-auto md:aspect-[4/5] bg-[#e8ede4] dark:bg-[#1e201c] rounded-[2.5rem] overflow-hidden border-2 border-dashed border-[#99ad85] dark:border-[#2d302a] flex flex-col items-center justify-center group transition-all cursor-pointer hover:bg-[#dfe6da] dark:hover:bg-[#252822]"
                       :class="{ 'border-solid border-transparent': previewUrl }">
                    
                    <div x-show="!previewUrl" class="flex flex-col items-center space-y-4 p-8 text-center pointer-events-none relative z-10">
                        <div class="w-20 h-20 rounded-full bg-white dark:bg-white/10 flex items-center justify-center shadow-sm">
                            <span class="material-symbols-outlined text-4xl text-primary">add_a_photo</span>
                        </div>
                        <div>
                            <p class="font-bold text-lg dark:text-white">点击上传或拍摄</p>
                            <p class="text-xs text-[#757a71] mt-1">支持 JPG, PNG (最大 10MB)</p>
                        </div>
                    </div>

                    <img :src="previewUrl" 
                         class="absolute inset-0 w-full h-full object-cover z-20 rounded-[2.5rem]" 
                         :style="previewUrl ? 'display: block;' : 'display: none;'"
                         style="display: none;">

                    <input type="file" name="photo" x-ref="fileInput" accept="image/*" class="hidden" @change="handleFileSelect" required>
                    
                    <button type="button" x-show="previewUrl" @click.prevent="resetImage"
                            class="absolute top-6 right-6 w-10 h-10 rounded-full bg-black/50 text-white backdrop-blur-md hover:bg-black/70 transition-colors z-30 flex items-center justify-center shadow-lg"
                            style="display: none;">
                        <span class="material-symbols-outlined text-xl">refresh</span>
                    </button>
                </label>
                
                <div x-show="fileName" class="mt-4 flex items-center justify-center gap-2 text-sm text-[#757a71] bg-white dark:bg-white/5 py-2 px-4 rounded-full shadow-sm border border-[#e0e2df] dark:border-[#2d302a] mx-auto w-fit"
                     style="display: none;">
                    <span class="material-symbols-outlined text-primary text-lg">check_circle</span>
                    <span class="font-bold truncate max-w-[200px]" x-text="fileName"></span>
                    <span class="text-xs opacity-70" x-text="'(' + fileSize + ')'"></span>
                </div>

                <!-- 餐次选择 -->
                <div class="mt-6 grid grid-cols-4 gap-4">
                    @foreach(['breakfast' => '早餐', 'lunch' => '午餐', 'dinner' => '晚餐', 'snack' => '加餐'] as $value => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="meal_type" value="{{ $value }}" x-model="mealType" class="peer hidden">
                            <div class="py-3 px-2 rounded-xl border border-[#e0e2df] dark:border-[#2d302a] text-center text-sm font-bold text-[#757a71] peer-checked:bg-primary peer-checked:text-white peer-checked:shadow-lg peer-checked:shadow-primary/30 transition-all hover:bg-white dark:hover:bg-white/5">
                                {{ $label }}
                            </div>
                        </label>
                    @endforeach
                </div>

                <!-- 提交按钮 -->
                <div class="mt-8"> 
                    <!-- 
                        [配色恢复]
                        恢复了 bg-[#141514] (黑色) 和 dark:bg-white (白色)
                        移除了灰色逻辑，移除了 disabled 属性，仅通过 :class 控制少许透明度以示区别(可选)
                        这里为了满足“不要太淡”，我仅在未就绪时设置 opacity-60，保证文字依然清晰可读
                    -->
                    <button type="button" 
                            @click="submitForm"
                            class="w-full py-4 rounded-2xl font-black text-lg shadow-xl transition-all active:scale-[0.98] flex items-center justify-center gap-2 min-h-[64px] bg-[#141514] dark:bg-white text-white dark:text-black"
                            :class="{ 'opacity-60 cursor-not-allowed': !isReady }">
                        <span x-text="buttonText"></span>
                    </button>
                </div>
                
                @error('photo')
                    <div class="mt-4 p-4 bg-red-50 text-red-500 rounded-xl flex items-center justify-center gap-2 animate-pulse">
                        <span class="material-symbols-outlined">error</span>
                        <p class="font-bold text-sm">{{ $message }}</p>
                    </div>
                @enderror

                @if($errors->has('meal_type'))
                    <div class="mt-4 p-4 bg-red-50 text-red-500 rounded-xl flex items-center justify-center gap-2 animate-pulse">
                        <span class="material-symbols-outlined">error</span>
                        <p class="font-bold text-sm">{{ $errors->first('meal_type') }}</p>
                    </div>
                @endif
                
            </form>
        </div>
    </div>
</x-app-layout>