<?php
$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad       = ($_POST["first-name"] ?? "") . " " . ($_POST["last-name"] ?? "");
    $email    = $_POST["email"] ?? "";
    $ulke     = $_POST["country"] ?? "";
    $sehir    = $_POST["city"] ?? "";
    $hakkinda = $_POST["about"] ?? "";

    $mesaj = "Kaydedildi! Ad: $ad | Email: $email | Şehir: $sehir, $ulke";
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Formu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 min-h-screen py-12 px-4">

<div class="max-w-2xl mx-auto">

    <h1 class="text-3xl font-bold text-white mb-8">Profil Ayarları</h1>

    <?php if ($mesaj != "") { ?>
        <div class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-lg px-4 py-3 mb-8 text-sm">
            <?php echo $mesaj; ?>
        </div>
    <?php } ?>

    <form method="post">
        <div class="space-y-12">

            <!-- BÖLÜM 1: Profil -->
            <div class="border-b border-white/10 pb-12">
                <h2 class="text-base/7 font-semibold text-white">Profil</h2>
                <p class="mt-1 text-sm/6 text-gray-400">Bu bilgiler herkese açık görüntülenir, dikkatli olun.</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

                    <!-- Kullanıcı adı -->
                    <div class="sm:col-span-4">
                        <label for="username" class="block text-sm/6 font-medium text-white">Kullanıcı Adı</label>
                        <div class="mt-2">
                            <div class="flex items-center rounded-md bg-white/5 pl-3 outline outline-1 -outline-offset-1 outline-white/10 focus-within:outline-2 focus-within:-outline-offset-2 focus-within:outline-indigo-500">
                                <span class="shrink-0 text-sm text-gray-400 select-none">site.com/</span>
                                <input id="username" type="text" name="username" placeholder="kullanici"
                                       class="block min-w-0 grow bg-transparent py-1.5 pr-3 pl-1 text-sm text-white placeholder:text-gray-500 focus:outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Hakkında -->
                    <div class="col-span-full">
                        <label for="about" class="block text-sm/6 font-medium text-white">Hakkında</label>
                        <div class="mt-2">
                            <textarea id="about" name="about" rows="3"
                                      class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-sm text-white outline outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500"></textarea>
                        </div>
                        <p class="mt-3 text-sm/6 text-gray-400">Kendinizden birkaç cümle yazın.</p>
                    </div>

                    <!-- Fotoğraf yükleme -->
                    <div class="col-span-full">
                        <label class="block text-sm/6 font-medium text-white">Kapak Fotoğrafı</label>
                        <div class="mt-2 flex justify-center rounded-lg border border-dashed border-white/25 px-6 py-10">
                            <div class="text-center">
                                <svg class="mx-auto size-12 text-gray-600" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.061Zm10.125-7.81a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Z" clip-rule="evenodd" fill-rule="evenodd"/>
                                </svg>
                                <div class="mt-4 flex text-sm text-gray-400">
                                    <label for="file-upload" class="relative cursor-pointer rounded-md font-semibold text-indigo-400 hover:text-indigo-300">
                                        <span>Dosya yükle</span>
                                        <input id="file-upload" type="file" name="file-upload" class="sr-only">
                                    </label>
                                    <p class="pl-1">ya da sürükle bırak</p>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">PNG, JPG, GIF — maks. 10MB</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- BÖLÜM 2: Kişisel Bilgiler -->
            <div class="border-b border-white/10 pb-12">
                <h2 class="text-base/7 font-semibold text-white">Kişisel Bilgiler</h2>
                <p class="mt-1 text-sm/6 text-gray-400">Posta alabileceğiniz kalıcı bir adres girin.</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

                    <div class="sm:col-span-3">
                        <label for="first-name" class="block text-sm/6 font-medium text-white">Ad</label>
                        <div class="mt-2">
                            <input id="first-name" type="text" name="first-name" autocomplete="given-name"
                                   class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-sm text-white outline outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500">
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="last-name" class="block text-sm/6 font-medium text-white">Soyad</label>
                        <div class="mt-2">
                            <input id="last-name" type="text" name="last-name" autocomplete="family-name"
                                   class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-sm text-white outline outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500">
                        </div>
                    </div>

                    <div class="sm:col-span-4">
                        <label for="email" class="block text-sm/6 font-medium text-white">E-posta</label>
                        <div class="mt-2">
                            <input id="email" type="email" name="email" autocomplete="email"
                                   class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-sm text-white outline outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500">
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="country" class="block text-sm/6 font-medium text-white">Ülke</label>
                        <div class="mt-2 grid grid-cols-1">
                            <select id="country" name="country"
                                    class="col-start-1 row-start-1 w-full appearance-none rounded-md bg-white/5 py-1.5 pr-8 pl-3 text-sm text-white outline outline-1 -outline-offset-1 outline-white/10 *:bg-gray-800 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500">
                                <option>Türkiye</option>
                                <option>Almanya</option>
                                <option>ABD</option>
                            </select>
                            <svg class="pointer-events-none col-start-1 row-start-1 mr-2 size-4 self-center justify-self-end text-gray-400" viewBox="0 0 16 16" fill="currentColor">
                                <path d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" fill-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>

                    <div class="col-span-full">
                        <label for="street-address" class="block text-sm/6 font-medium text-white">Sokak Adresi</label>
                        <div class="mt-2">
                            <input id="street-address" type="text" name="street-address"
                                   class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-sm text-white outline outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500">
                        </div>
                    </div>

                    <div class="sm:col-span-2 sm:col-start-1">
                        <label for="city" class="block text-sm/6 font-medium text-white">Şehir</label>
                        <div class="mt-2">
                            <input id="city" type="text" name="city"
                                   class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-sm text-white outline outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500">
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="postal-code" class="block text-sm/6 font-medium text-white">Posta Kodu</label>
                        <div class="mt-2">
                            <input id="postal-code" type="text" name="postal-code"
                                   class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-sm text-white outline outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500">
                        </div>
                    </div>

                </div>
            </div>

            <!-- BÖLÜM 3: Bildirimler -->
            <div class="border-b border-white/10 pb-12">
                <h2 class="text-base/7 font-semibold text-white">Bildirimler</h2>
                <p class="mt-1 text-sm/6 text-gray-400">Hangi bildirimleri almak istediğini seç.</p>

                <div class="mt-10 space-y-10">

                    <!-- Checkbox grubu -->
                    <fieldset>
                        <legend class="text-sm/6 font-semibold text-white">E-posta ile</legend>
                        <div class="mt-6 space-y-6">
                            <div class="flex gap-3">
                                <input id="comments" type="checkbox" name="comments"
                                       class="mt-1 size-4 rounded border-white/10 bg-white/5 accent-indigo-500">
                                <div class="text-sm">
                                    <label for="comments" class="font-medium text-white">Yorumlar</label>
                                    <p class="text-gray-400">Biri yorum yaptığında bildir.</p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <input id="offers" type="checkbox" name="offers"
                                       class="mt-1 size-4 rounded border-white/10 bg-white/5 accent-indigo-500">
                                <div class="text-sm">
                                    <label for="offers" class="font-medium text-white">Teklifler</label>
                                    <p class="text-gray-400">Yeni bir teklif olduğunda bildir.</p>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Radio grubu -->
                    <fieldset>
                        <legend class="text-sm/6 font-semibold text-white">Push Bildirimleri</legend>
                        <p class="mt-1 text-sm/6 text-gray-400">SMS ile telefonuna gönderilir.</p>
                        <div class="mt-6 space-y-6">
                            <div class="flex items-center gap-3">
                                <input id="push-all" type="radio" name="push-notifications" value="hepsi" checked
                                       class="size-4 accent-indigo-500">
                                <label for="push-all" class="text-sm font-medium text-white">Hepsi</label>
                            </div>
                            <div class="flex items-center gap-3">
                                <input id="push-email" type="radio" name="push-notifications" value="email"
                                       class="size-4 accent-indigo-500">
                                <label for="push-email" class="text-sm font-medium text-white">E-posta ile aynı</label>
                            </div>
                            <div class="flex items-center gap-3">
                                <input id="push-none" type="radio" name="push-notifications" value="hic"
                                       class="size-4 accent-indigo-500">
                                <label for="push-none" class="text-sm font-medium text-white">Bildirim yok</label>
                            </div>
                        </div>
                    </fieldset>

                </div>
            </div>

        </div>

        <!-- Butonlar -->
        <div class="mt-6 flex items-center justify-end gap-x-6">
            <input type="reset" value="İptal"
                   class="text-sm font-semibold text-white cursor-pointer hover:text-gray-300">
            <input type="submit" value="Kaydet"
                   class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-400 cursor-pointer transition">
        </div>

    </form>
</div>

</body>
</html>