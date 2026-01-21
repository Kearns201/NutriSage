@props(['value', 'label', 'description'])

<label class="cursor-pointer relative group">
    <!--
        [架构修正]
        1. 移除了old() 的 PHP 选中逻辑，完全移交给 AlpineJS 的 x-model 处理。
        2. 增加了 x-model.number="calorieDeficit" 实现双向绑定。
        3. 增加了 @change="calculateAll()" 触发计算。
    -->
    <input type="radio"
           name="calorie_deficit"
           value="{{ $value }}"
           x-model.number="calorieDeficit"
           @change="calculateAll()"
           class="target-radio peer hidden">

    <div class="h-full py-3 px-3 rounded-xl border-2 border-[#e0e2df] dark:border-[#2d302a] text-center transition-all hover:bg-white dark:hover:bg-white/5
                peer-checked:border-primary peer-checked:bg-primary/5 peer-checked:text-primary">
        <div class="font-bold text-sm text-[#383D43] dark:text-gray-300 peer-checked:text-primary">{{ $label }}</div>
        <div class="text-[10px] text-gray-400 mt-0.5 peer-checked:text-primary/70">{{ $description }}</div>
    </div>
</label>
