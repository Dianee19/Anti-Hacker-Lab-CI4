<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hands-On Activity: The Anti-Hacker Lab</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6 text-slate-800">

    <div class="w-full max-w-xl bg-white rounded-2xl shadow-xl shadow-slate-100 border border-slate-100 overflow-hidden">
        
        <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-8 py-6 text-white">
            <h2 class="text-2xl font-bold tracking-tight">Hands-On Activity: The Anti-Hacker Lab</h2>
            <p class="text-slate-300 text-sm mt-1">Web Application Security Filter Demonstration</p>
        </div>

        <div class="p-8 space-y-6">
            
            <div class="border border-slate-200 rounded-xl p-5 bg-slate-50/50 relative pt-6">
                <span class="absolute -top-3 left-4 bg-white px-3 text-sm font-bold text-slate-700 tracking-wide border border-slate-200 rounded-full shadow-sm">
                    CSRF Protection
                </span>

                <form action="<?= base_url('index.php/submit-handle') ?>" method="post" class="space-y-4">
                    
                    <?= csrf_field() ?>

                    <div class="space-y-2">
                        <label for="user_input" class="block text-sm font-semibold text-slate-600">
                            Input Test (Try HTML tags):
                        </label>
                        <input 
                            type="text" 
                            name="user_input" 
                            id="user_input" 
                            placeholder="Enter text..." 
                            required
                            class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition-all font-medium text-slate-700 placeholder-slate-400 text-sm"
                        >
                    </div>

                    <button 
                        type="submit" 
                        class="w-full sm:w-auto px-6 py-2.5 bg-slate-800 hover:bg-slate-700 text-white font-medium text-sm rounded-xl transition-all shadow-sm flex items-center justify-center gap-2"
                    >
                        Submit Form
                    </button>
                </form>
            </div>

            <?php if (isset($user_input)): ?>
                <div class="pt-2">
                    <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-5 space-y-3">
                        <div class="flex items-center gap-2 text-emerald-800">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-emerald-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                            </svg>
                            <h4 class="font-bold text-xs uppercase tracking-wider">Verification Result</h4>
                        </div>
                        
                        <div class="bg-white rounded-xl p-4 border border-emerald-100 shadow-sm">
                            <span class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Literal Display:</span>
                            <p class="font-mono text-slate-700 break-words text-sm bg-slate-50 p-2.5 rounded border border-slate-100">
                                <?= esc($user_input) ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>