<x-app-layout>
    <x-slot name="title">编辑资料 - NutriSage</x-slot>

    <!--
        [架构修正]
        1. x-data 接收控制器计算出的 derivedActivityLevel 和 derivedDeficit。
        2. 如果是新用户，这些值为 null，实现“未选择”状态。
    -->
    <div class="max-w-2xl mx-auto pb-4"
         x-data="profileForm({
             gender: '{{ old('gender', $profile->gender ?? 'male') }}',
             age: {{ old('age', $profile->age ?? 25) }},
             height: {{ old('height_cm', $profile->height_cm ?? 170) }},
             weight: {{ old('current_weight', $profile->current_weight ?? 65) }},
             bmr: {{ old('bmr', $profile->bmr ?? 1500) }},
             isCustom: {{ old('is_custom_bmr', $profile->is_custom_bmr ?? false) ? 'true' : 'false' }},
             activityLevel: {{ old('activity_level', $derivedActivityLevel) ?? 'null' }},
             calorieDeficit: {{ old('calorie_deficit', $derivedDeficit) ?? 'null' }}
         })">

        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('profile') }}" class="w-10 h-10 rounded-full bg-white dark:bg-white/10 flex items-center justify-center border border-[#e0e2df] dark:border-[#2d302a] text-[#757a71]">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <h1 class="text-3xl font-black text-[#141514] dark:text-white">更新身体数据</h1>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="bg-white dark:bg-[#1e201c] rounded-[2.5rem] p-6 md:p-10 border border-[#e0e2df] dark:border-[#2d302a] shadow-sm space-y-8">
            @csrf
            @method('PATCH')

            <!-- 基本信息 -->
            <div class="space-y-4">
                <h3 class="text-lg font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">person</span>
                    基本信息
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#757a71] uppercase tracking-wide mb-2">昵称</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-3 rounded-xl bg-[#f8f9f6] dark:bg-black/20 border-transparent focus:border-primary font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#757a71] uppercase tracking-wide mb-2">性别</label>
                        <select name="gender" x-model="gender" @change="calculateAll()" class="w-full px-4 py-3 rounded-xl bg-[#f8f9f6] dark:bg-black/20 border-transparent focus:border-primary font-bold appearance-none">
                            <option value="male">男</option>
                            <option value="female">女</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#757a71] uppercase tracking-wide mb-2">年龄</label>
                    <input type="number" name="age" x-model.number="age" @input="calculateAll()" required min="10" max="100" class="w-full px-4 py-3 rounded-xl bg-[#f8f9f6] dark:bg-black/20 border-transparent focus:border-primary font-bold">
                </div>
            </div>

            <hr class="border-[#e0e2df] dark:border-[#2d302a]">

            <!-- 身体数据 & BMR 高级设置 -->
            <div class="space-y-6">
                <!-- Flex 布局修正开关对齐 -->
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">accessibility_new</span>
                        身体指标
                    </h3>

                    <label class="flex items-center gap-3 cursor-pointer select-none">
                        <span class="text-xs font-bold text-[#757a71]">手动输入 BMR</span>
                        <!-- 使用 x-model 绑定 isCustom -->
                        <div class="relative">
                            <input type="checkbox" class="peer sr-only" x-model="isCustom" @change="calculateAll()">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary"></div>
                        </div>
                    </label>

                    <!-- 修正 x-if 语法：使用 template 包裹 -->
                    <template x-if="!isCustom">
                        <input type="hidden" name="is_custom_bmr" value="0">
                    </template>
                    <!-- 当手动开启时，提交 1 -->
                    <template x-if="isCustom">
                        <input type="hidden" name="is_custom_bmr" value="1">
                    </template>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#757a71] uppercase tracking-wide mb-2">身高 (cm)</label>
                        <input type="number" name="height_cm" x-model.number="height" @input="calculateAll()" required step="0.1"
                               class="w-full px-4 py-3 rounded-xl bg-[#f8f9f6] dark:bg-black/20 border-transparent focus:border-primary font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#757a71] uppercase tracking-wide mb-2">体重 (kg)</label>
                        <input type="number" name="current_weight" x-model.number="weight" @input="calculateAll()" required step="0.1"
                               class="w-full px-4 py-3 rounded-xl bg-[#f8f9f6] dark:bg-black/20 border-transparent focus:border-primary font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#757a71] uppercase tracking-wide mb-2 flex items-center justify-between">
                            <span>BMR (基础代谢)</span>
                            <span x-show="!isCustom" class="text-[10px] bg-gray-200 px-1.5 py-0.5 rounded text-gray-500">自动计算</span>
                        </label>
                        <input type="number" name="bmr" x-model.number="bmr" required
                               :readonly="!isCustom"
                               @input="calculateTarget()"
                               :class="{'opacity-60 bg-gray-100 cursor-not-allowed': !isCustom, 'bg-[#f8f9f6] border-primary ring-1 ring-primary': isCustom}"
                               class="w-full px-4 py-3 rounded-xl border-transparent focus:border-primary font-bold transition-all">
                    </div>
                </div>
            </div>

            <hr class="border-[#e0e2df] dark:border-[#2d302a]">

            <!-- 目标设定 -->
            <div class="space-y-4">
                <h3 class="text-lg font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">flag</span>
                    目标计算
                </h3>

                <div>
                    <label class="block text-xs font-bold text-[#757a71] uppercase tracking-wide mb-2">日常活动强度</label>
                    <select name="activity_level" x-model.number="activityLevel" @change="calculateAll()" required class="w-full px-4 py-3 rounded-xl bg-[#f8f9f6] dark:bg-black/20 border-transparent focus:border-primary font-bold appearance-none">
                        <!-- [UI修正] 当 activityLevel 为 null 时显示占位选项 -->
                        <option value="" disabled :selected="activityLevel === null">-- 请选择活动强度 --</option>
                        <option value="1.2">久坐不动 (办公室工作)</option>
                        <option value="1.375">轻度运动 (每周1-3次)</option>
                        <option value="1.55">中度运动 (每周3-5次)</option>
                        <option value="1.725">高强度运动 (每周6-7次)</option>
                        <option value="1.9">专业运动员</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#757a71] uppercase tracking-wide mb-3">选择你的目标</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <!-- 增肌相关 -->
                        <div class="space-y-2">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">🏋️‍♂️ 增肌相关</p>
                            <div class="grid grid-cols-2 gap-2">
                                <x-target-radio value="-200" label="增肌减脂" description="同时增肌降脂" />
                                <x-target-radio value="300" label="纯增肌" description="追求肌肉体积" />
                            </div>
                        </div>

                        <!-- 减脂相关 -->
                        <div class="space-y-2">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">⚖️ 减脂/减重</p>
                            <div class="grid grid-cols-2 gap-2">
                                <x-target-radio value="-300" label="减脂减重" description="标准减脂流程" />
                                <x-target-radio value="-500" label="纯减重" description="快速降低体重" />
                            </div>
                        </div>

                        <!-- 增重相关 -->
                        <div class="space-y-2">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">🍽️ 增重相关</p>
                            <div class="grid grid-cols-2 gap-2">
                                <x-target-radio value="500" label="健康增重" description="增肌+适量脂肪" />
                                <x-target-radio value="800" label="增脂增重" description="快速提升体重" />
                            </div>
                        </div>

                        <!-- 维持相关 -->
                        <div class="space-y-2">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">🧘‍♀️ 维持现状</p>
                            <div class="grid grid-cols-2 gap-2">
                                <x-target-radio value="0" label="维持体重" description="保持当前状态" />
                                <x-target-radio value="-100" label="维持体脂" description="控制脂肪比例" />
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- 实时预览区 -->
            <div class="bg-[#FDFCF7] dark:bg-white/5 border border-[#f0f0eb] dark:border-[#2d302a] rounded-2xl p-4 flex justify-between items-center transition-all duration-300"
                 :class="{'opacity-50 grayscale': !calculatedTarget}">
                <div>
                    <p class="text-xs font-bold text-[#757a71] uppercase">预计每日目标</p>
                    <p class="text-[10px] text-gray-400">基于 BMR x 活动系数 + 目标调整</p>
                </div>
                <div class="text-right">
                    <template x-if="calculatedTarget > 0">
                        <div>
                            <span class="text-2xl font-black text-primary" x-text="calculatedTarget"></span>
                            <span class="text-sm font-bold text-[#757a71]">kcal</span>
                        </div>
                    </template>
                    <template x-if="!calculatedTarget">
                        <span class="text-sm font-bold text-gray-400">待完善信息</span>
                    </template>
                </div>
            </div>

            <!-- 提交 -->
            <button type="submit"
                    :disabled="!calculatedTarget"
                    class="w-full bg-primary text-white font-black py-4 rounded-xl shadow-lg shadow-primary/30 hover:bg-[#8a9e75] active:scale-[0.98] transition-all text-lg disabled:opacity-50 disabled:cursor-not-allowed">
                保存并更新计划
            </button>
        </form>
    </div>

    <!-- Alpine.js 逻辑 -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('profileForm', (initialData) => ({
                gender: initialData.gender,
                age: initialData.age,
                height: initialData.height,
                weight: initialData.weight,
                bmr: initialData.bmr,
                isCustom: initialData.isCustom,
                activityLevel: initialData.activityLevel,
                calorieDeficit: initialData.calorieDeficit,
                calculatedTarget: 0,

                init() {
                    this.calculateAll();
                },

                // 统一计算函数
                calculateAll() {
                    this.calculateBMR();
                    this.calculateTarget();
                },

                calculateBMR() {
                    // 如果手动模式，不覆盖 BMR
                    if (this.isCustom) return;

                    if (!this.weight || !this.height || !this.age) {
                        return; // 数据不全不计算
                    }

                    let result = 0;
                    // Mifflin-St Jeor 公式
                    if (this.gender === 'male') {
                        result = (10 * this.weight) + (6.25 * this.height) - (5 * this.age) + 5;
                    } else {
                        result = (10 * this.weight) + (6.25 * this.height) - (5 * this.age) - 161;
                    }

                    this.bmr = Math.round(result);
                },

                calculateTarget() {
                    // [逻辑修正] 如果任意关键数据缺失，则目标为 0
                    if (!this.bmr || !this.activityLevel || this.calorieDeficit === null) {
                        this.calculatedTarget = 0;
                        return;
                    }

                    // TDEE = BMR * Activity Level
                    let tdee = this.bmr * this.activityLevel;

                    // Target = TDEE + Deficit
                    let target = tdee + this.calorieDeficit;

                    // 安全底线 1200 kcal
                    this.calculatedTarget = Math.round(Math.max(1200, target));
                }
            }));
        });
    </script>
</x-app-layout>
