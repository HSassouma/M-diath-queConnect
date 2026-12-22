<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/output.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <title>Connexion | MédiathèqueConnect</title>
</head>
<body id="login_body" class="flex min-h-screen justify-center bg-[#F8F8F5] bg-[url('../img/Gemini_Generated_Image_18f16fe925fbb83d.jpeg')] bg-cover bg-[position:70%_50%] bg-no-repeat bg-fixed px-4 py-6 font-sans text-[#102B22] antialiased supports-[height:100dvh]:min-h-dvh sm:p-7 md:landscape:justify-end md:landscape:bg-[position:left_center] md:landscape:py-8 md:landscape:pl-8 md:landscape:pr-[max(24px,calc(28vw-200px))] [@media(min-width:768px)_and_(min-aspect-ratio:3/2)]:bg-contain [@media(min-width:768px)_and_(orientation:portrait)_and_(min-height:1000px)]:bg-[length:auto_107.5%] [@media(min-width:768px)_and_(orientation:portrait)_and_(min-height:1000px)]:bg-left-bottom">

    <section class="relative z-[1] my-auto flex w-full max-w-[400px] flex-col gap-[18px] overflow-hidden rounded-[18px] border border-[rgba(16,43,34,0.08)] bg-white px-6 pb-6 pt-[29px] shadow-[0_24px_48px_-24px_rgba(6,28,20,0.42),0_8px_18px_-12px_rgba(6,28,20,0.18)] sm:gap-[17px] sm:rounded-[20px] sm:px-7 sm:pt-[30px] md:landscape:px-[30px] md:landscape:pb-[26px] md:landscape:pt-8">
        <div class="grid grid-cols-[auto_auto] items-center justify-center gap-x-3 gap-y-0.5 border-b border-[#E6EEE9] pb-4">
            <i class="fa-solid fa-book-open row-[1/3] grid! size-[42px] place-items-center rounded-xl bg-[#1B4D3B] text-[1.05rem] text-white shadow-[0_6px_14px_-8px_rgba(16,43,34,0.55)]"></i>
            <h2 class="self-end text-[clamp(1rem,4.4vw,1.08rem)] font-bold leading-[1.2] tracking-[-0.01em] text-[#102B22]">Médiathèque<span class="text-[#26795A]">Connect</span></h2>
            <p class="self-start text-[clamp(0.6rem,2.5vw,0.67rem)] font-semibold leading-[1.4] tracking-[0.06em] text-[#5B7067] uppercase">Lire · Apprendre · Découvrir</p>
        </div>

        <div class="flex flex-col items-center gap-1 text-center">
            <div class="mb-0.5 grid size-9 place-items-center rounded-[50%] bg-[#EAF5EF] text-[0.9rem] text-[#1B4D3B]">
                <i class="fa-solid fa-user-gear"></i>
            </div>
            <h1 class="text-[clamp(1.4rem,3vw,1.55rem)] font-bold leading-[1.15] tracking-[-0.02em] text-[#102B22]">Connexion</h1>
            <p class="text-[0.86rem] leading-[1.45] text-[#5B7067]">Accéder à votre espace administrateur</p>
        </div>
         <?php if (isset($_GET["error"])): ?>
    <p class="text-white text-sm mb-4 bg-red-300 font-semibold rounded-2xl p-3 shadow shadow-red-500 text-center">
        Invalid email or password
    </p>
<?php endif; ?>

        <form class="flex flex-col gap-3" action="auth.php" method="POST">
            <div class="group relative flex items-center">
                <i class="fa-solid fa-envelope pointer-events-none absolute left-[15px] text-[0.86rem] text-[#758C82] transition-[color] duration-200 ease-[ease] group-focus-within:text-[#26795A]"></i>
                <input class="h-12 w-full rounded-[10px] border border-[#D6E2DC] bg-[#FAFCFB] py-0 pl-10 pr-3.5 text-[0.9rem] text-[#102B22] outline-none transition-[border-color,background-color,box-shadow] duration-200 ease-[ease] placeholder:text-[#7B9087] hover:border-[#B6CEC3] focus:border-[#26795A] focus:bg-white focus:shadow-[0_0_0_3px_rgba(38,121,90,0.14)] sm:h-[50px]" type="email" name="email" placeholder="Adresse email" required>
            </div>

            <div class="group relative flex items-center">
                <i class="fa-solid fa-lock pointer-events-none absolute left-[15px] text-[0.86rem] text-[#758C82] transition-[color] duration-200 ease-[ease] group-focus-within:text-[#26795A]"></i>
                <input class="h-12 w-full rounded-[10px] border border-[#D6E2DC] bg-[#FAFCFB] py-0 pl-10 pr-3.5 text-[0.9rem] text-[#102B22] outline-none transition-[border-color,background-color,box-shadow] duration-200 ease-[ease] placeholder:text-[#7B9087] hover:border-[#B6CEC3] focus:border-[#26795A] focus:bg-white focus:shadow-[0_0_0_3px_rgba(38,121,90,0.14)] sm:h-[50px]" type="password" name="password" placeholder="Mot de passe" required>
            </div>

            <button type="submit" class="mt-0.5 inline-flex h-12 w-full cursor-pointer items-center justify-center gap-2.5 rounded-[10px] border-0 bg-[#1B4D3B] px-5 py-0 text-[0.92rem] font-semibold tracking-[0.01em] text-white shadow-[0_10px_20px_-12px_rgba(16,43,34,0.55)] transition-[background-color,translate,box-shadow] duration-200 ease-[ease] hover:-translate-y-px hover:bg-[#226147] hover:shadow-[0_14px_24px_-12px_rgba(16,43,34,0.6)] active:translate-y-0 active:bg-[#17402F] active:shadow-[0_8px_16px_-12px_rgba(16,43,34,0.55)] focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-[#26795A] sm:h-[50px]">
                <i class="fa-solid fa-right-to-bracket"></i>
                Se connecter
            </button>
        </form>

        <div class="flex items-center justify-center gap-[7px] border-t border-[#E6EEE9] pt-3.5 text-[0.76rem] text-[#5B7067]">
            <i class="fa-solid fa-book-open text-[0.76rem] text-[#26795A]"></i>
            MédiathèqueConnect © 2026
        </div>
    </section>

</body>
</html>
