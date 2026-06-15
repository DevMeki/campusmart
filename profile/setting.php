<?php include 'session_check.php'; ?>
<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Settings - CampusMarket Vendor Portal</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <?php include "../theme.php"?>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>

<body class="bg-surface text-on-surface font-body-md min-h-screen">
    <?php include "../components/profile_header.php"; ?>
    <div class="flex pt-16 min-h-screen">
        <?php include "../components/profile_nav.php"; ?>
        <main class="pt-24 pb-24 lg:ml-64 px-4 md:px-8 max-w-container-max mx-auto">
            <div class="mb-8">
                <h1 class="font-headline-lg text-headline-lg text-on-surface">Account Settings</h1>
                <p class="text-on-surface-variant font-body-md mt-1">Manage your student profile and portal preferences.</p>
            </div>
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
                <!-- Left Column -->
                <div class="xl:col-span-2 space-y-8">
                    <!-- Profile Section -->
                    <section class="bg-surface-container-lowest rounded-xl p-8 shadow-sm border border-outline-variant/10">
                        <form id="profile-form">
                            <div class="flex items-center gap-6 mb-8">
                                <div class="relative group">
                                    <img id="profile-img" class="w-24 h-24 rounded-full object-cover border-4 border-primary/10" src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['full_name']); ?>&background=006b3f&color=fff" />
                                </div>
                                <div>
                                    <h3 id="display-name" class="font-headline-md text-on-surface"><?php echo htmlspecialchars($_SESSION['full_name']); ?></h3>
                                    <p id="vendor-since" class="text-on-surface-variant text-label-md">Verified Student</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-label-md text-on-surface-variant">Full Name</label>
                                    <input name="full_name" required class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface-container-low focus:border-primary outline-none transition-all" type="text" />
                                </div>
                                <div class="space-y-2">
                                    <label class="text-label-md text-on-surface-variant">Department</label>
                                    <input name="department" class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface-container-low focus:border-primary outline-none transition-all" type="text" />
                                </div>
                                <div class="space-y-2">
                                    <label class="text-label-md text-on-surface-variant">University (Verified)</label>
                                    <div class="flex items-center gap-3 w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface-container-highest text-on-surface-variant cursor-not-allowed">
                                        <span class="material-symbols-outlined text-[20px]">account_balance</span>
                                        <span id="university-display">...</span>
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-label-md text-on-surface-variant">Level</label>
                                    <select name="level" class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface-container-low focus:border-primary outline-none transition-all">
                                        <option value="">Select Level</option>
                                        <option value="100">100 Level</option>
                                        <option value="200">200 Level</option>
                                        <option value="300">300 Level</option>
                                        <option value="400">400 Level</option>
                                        <option value="500">500 Level</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="mt-8 bg-primary text-on-primary px-8 py-3 rounded-xl font-bold hover:opacity-90 transition-all">Save Profile</button>
                        </form>
                    </section>

                    <!-- Campus Verification Card -->
                    <section class="bg-surface-container-lowest rounded-xl p-8 shadow-sm border border-outline-variant/10">
                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <h3 class="font-headline-md text-on-surface">Campus Verification</h3>
                                <p class="text-on-surface-variant text-label-md">Status of your student credentials</p>
                            </div>
                            <div class="bg-primary/10 text-primary px-4 py-1.5 rounded-full border border-primary flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">verified</span>
                                <span class="font-label-md">Campus Verified</span>
                            </div>
                        </div>
                        <div class="p-4 bg-surface-container-low rounded-lg border border-outline-variant/50 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-lg bg-primary-container/20 flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined text-[32px]">badge</span>
                                </div>
                                <div>
                                    <p class="text-on-surface-variant text-label-sm uppercase tracking-wider">Student Reg. Number</p>
                                    <p id="reg-number-display" class="font-bold text-headline-md tracking-widest text-on-surface">...</p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Right Column -->
                <div class="space-y-8">
                    <!-- Security Card -->
                    <section class="bg-surface-container-lowest rounded-xl p-8 shadow-sm border border-outline-variant/10">
                        <form id="password-form">
                            <h3 class="font-headline-md text-on-surface mb-6 flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary">security</span>
                                Security
                            </h3>
                            <div class="space-y-4">
                                <div class="space-y-2">
                                    <label class="text-label-md text-on-surface-variant">Current Password</label>
                                    <input name="current_password" required class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface-container-low focus:border-primary outline-none transition-all" placeholder="••••••••" type="password" />
                                </div>
                                <div class="space-y-2">
                                    <label class="text-label-md text-on-surface-variant">New Password</label>
                                    <input name="new_password" required class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface-container-low focus:border-primary outline-none transition-all" placeholder="••••••••" type="password" />
                                </div>
                                <button type="submit" class="w-full py-3 mt-4 border-2 border-primary text-primary font-bold rounded-lg hover:bg-primary/5 transition-colors">Update Password</button>
                            </div>
                        </form>
                    </section>

                    <!-- Session Card -->
                    <section class="bg-surface-container-lowest rounded-xl p-8 shadow-sm border border-outline-variant/10">
                        <h3 class="font-headline-md text-on-surface mb-6">Session</h3>
                        <div class="space-y-4">
                            <a href="../api/auth/logout.php" class="w-full py-3 bg-secondary-container text-on-secondary-container font-bold rounded-lg hover:opacity-90 transition-all flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined">logout</span>
                                Logout
                            </a>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>
    <?php include "../components/profile_footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        async function fetchUserSettings() {
            try {
                const response = await fetch('../api/profile/get_user_settings.php');
                const result = await response.json();
                
                if (result.success) {
                    const user = result.user;
                    const form = document.getElementById('profile-form');
                    form.full_name.value = user.full_name;
                    form.department.value = user.department || '';
                    form.level.value = user.level || '';
                    
                    document.getElementById('university-display').textContent = user.university_name;
                    document.getElementById('reg-number-display').textContent = user.reg_number;
                }
            } catch (error) {
                console.error('Error fetching settings:', error);
            }
        }

        // Profile Update
        document.getElementById('profile-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                const response = await fetch('../api/profile/update_user_settings.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    Swal.fire('Success', result.message, 'success');
                    document.getElementById('display-name').textContent = formData.get('full_name');
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'An unexpected error occurred.', 'error');
            }
        });

        // Password Update
        document.getElementById('password-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                const response = await fetch('../api/profile/update_password.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    Swal.fire('Success', result.message, 'success');
                    e.target.reset();
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'An unexpected error occurred.', 'error');
            }
        });

        document.addEventListener('DOMContentLoaded', fetchUserSettings);
    </script>
</body>
</html>
