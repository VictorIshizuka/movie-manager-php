 <div class="w-full max-w-sm">
   <div class="mb-8 flex items-center text-gray-400 bg-gray-900 border border-gray-800 rounded-sm p-1">
     <a href="/login" class="flex-1 hover:text-white transition py-2 text-center transition-all">Login</a>
     <a href="/register" class="flex-1 bg-gray-800 text-purple-400 font-bold rounded-sm py-2 text-center transition-all">Cadastro</a>
   </div>

   <div class="h-28 flex flex-col justify-center">
     <h2 class="text-2xl font-bold text-white font-rammetto leading-none">
       <?= $view == 'login' ? 'Acesse sua conta' : 'Crie sua conta' ?>
     </h2>
     <?php if ($view == 'login'): ?>
       <p class="text-gray-500 text-sm mt-2">Preencha seus dados para continuar.</p>
     <?php else: ?>
       <p class="invisible text-sm mt-2">Espaço reservado</p>
     <?php endif; ?>
   </div>

   <form action="/register" method="POST" class="space-y-5">

     <div class="relative">
       <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-600">
         <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
           <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
         </svg>
       </div>
       <input type="text" name="name" placeholder="Nome"
         class="w-full pl-10 pr-4 py-3 rounded-sm bg-transparent border border-gray-800 text-white focus:outline-none focus:border-purple-600 focus:ring-1 focus:ring-purple-600 transition-all placeholder:text-gray-600">
     </div>
     <?php if ($error = get_error($errors, 'name')): ?>
       <p class="text-red-500 text-xs mt-1 ml-1 animate-pulse italic">
         <?= $error ?>
       </p>
     <?php endif; ?>

     <div class="relative">
       <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-600">
         <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
           <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
         </svg>
       </div>
       <input type="email" name="email" placeholder="E-mail"
         class="w-full pl-10 pr-4 py-3 rounded-sm bg-transparent border border-gray-800 text-white focus:outline-none focus:border-purple-600 focus:ring-1 focus:ring-purple-600 transition-all placeholder:text-gray-600">
     </div>
     <?php if ($error = get_error($errors, 'email')): ?>
       <p class="text-red-500 text-xs mt-1 ml-1 animate-pulse italic">
         <?= $error ?>
       </p>
     <?php endif; ?>

     <div class="relative">
       <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-600">
         <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
           <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
         </svg>
       </div>
       <input type="email" name="email_confirmed" placeholder="Confirmar e-mail"
         class="w-full pl-10 pr-4 py-3 rounded-sm bg-transparent border border-gray-800 text-white focus:outline-none focus:border-purple-600 focus:ring-1 focus:ring-purple-600 transition-all placeholder:text-gray-600">
     </div>

     <div class="relative">
       <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-600">
         <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
           <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
         </svg>
       </div>
       <input type="password" name="password" placeholder="Senha"
         class="w-full pl-10 pr-4 py-3 rounded-sm bg-transparent border border-gray-800 text-white focus:outline-none focus:border-purple-600 focus:ring-1 focus:ring-purple-600 transition-all placeholder:text-gray-600">
     </div>
     <?php if ($error = get_error($errors, 'password')): ?>
       <p class="text-red-500 text-xs mt-1 ml-1 animate-pulse italic">
         <?= $error ?>
       </p>
     <?php endif; ?>

     <button type="submit"
       class="w-full py-3 px-4 bg-purple-700 hover:bg-purple-600 text-white font-semibold rounded-sm transition-all shadow-lg shadow-purple-900/40 uppercase tracking-widest">
       Criar
     </button>
   </form>
 </div>