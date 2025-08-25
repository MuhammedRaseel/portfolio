<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Muhammed Raseel P</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Place favicon.ico in the root directory -->
    <link rel="shortcut icon" href="<?php echo base_url() ?>assets/images/logo/favicon-16x16.png" type="image/x-icon">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&amp;family=Play:wght@400;700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- All css here -->
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/app.css">
    <style>
        .scrollable-container {
            max-height: 600px;
            /* Set your desired height */
            overflow-y: auto;
            /* Enable vertical scrolling */
        }
    </style>
</head>

<body x-data x-bind="$store.global.documentBody" class="is-header-blur navigation:horizontal">

    <!-- Page Wrapper -->
    <div id="root" class="min-h-100vh flex grow bg-slate-50 dark:bg-navy-900" x-cloak>
        <!-- Sidebar -->
        <div class="sidebar print:hidden sm:hidden">
            <!-- Main Sidebar -->
            <div class="main-sidebar">
                <div class="flex h-full w-full flex-col items-center border-r border-slate-150 bg-white dark:border-navy-700 dark:bg-navy-800">
                    <!-- Application Logo -->
                    <div class="flex pt-4">
                        <a href="index.html">
                            <img class="size-11 transition-transform duration-500 ease-in-out hover:rotate-[360deg]" src="images/app-logo.svg" alt="logo" />
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- App Header Wrapper-->
        <nav class="header before:bg-white dark:before:bg-navy-750 print:hidden">
            <!-- App Header  -->
            <div class="header-container relative flex w-full bg-white dark:bg-navy-700 print:hidden sm:flex-col">
                <!-- Header Items -->
                <div class="flex w-full items-center justify-between sm:h-16">
                    <div class="hidden items-center space-x-2 sm:flex">
                        <span class="text-xl font-semibold uppercase text-slate-700 dark:text-navy-100">
                            <img style="width:150px " src="<?php echo base_url() ?>assets/images/logo/raseel.png" />
                        </span>
                    </div>

                    <div class="-mr-1.5 flex items-center space-x-2">
                        <div class="avatar size-12">
                            <img class="rounded-lg" src="<?php echo base_url() ?>assets/images/profile2.jpeg" alt="avatar" />
                        </div>
                        <button class="btn font-medium text-slate-700 hover:bg-slate-300/20 active:bg-slate-300/25 dark:text-navy-100 dark:hover:bg-navy-300/20 dark:active:bg-navy-300/25">
                            Log Out
                        </button>
                    </div>
                </div>

                <!-- CHANGE 1: Initialize Alpine.js with the new 'editingWork' state variable -->
                <div x-data="{ activeTab: 'tabcontact', editingWork: null }" class="tabs flex flex-col">
                    <div class="is-scrollbar-hidden overflow-x-auto rounded-lg bg-slate-200 text-slate-600 dark:bg-navy-800 dark:text-navy-200">
                        <!-- The tab buttons remain the same -->
                        <div class="tabs-list flex px-1.5 py-1">
                            <button @click="activeTab = 'tabcontact'; editingWork = null" :class="activeTab === 'tabcontact' ? 'bg-white shadow dark:bg-navy-500 dark:text-navy-100' : 'hover:text-slate-800 focus:text-slate-800 dark:hover:text-navy-100 dark:focus:text-navy-100'" class="btn shrink-0 space-x-2 px-3 py-1.5 font-medium">
                                <i class="material-icons" style="font-size: 1.5rem;">message</i>
                                <span> Messages </span>
                            </button>
                            <button @click="activeTab = 'tabwork'; editingWork = null" :class="activeTab === 'tabwork' ? 'bg-white shadow dark:bg-navy-500 dark:text-navy-100' : 'hover:text-slate-800 focus:text-slate-800 dark:hover:text-navy-100 dark:focus:text-navy-100'" class="btn shrink-0 space-x-2 px-3 py-1.5 font-medium">
                                <i class="material-icons" style="font-size: 1.5rem;">work</i>
                                <span>Works</span>
                            </button>
                            <button @click="activeTab = 'tabaddwork'; editingWork = null" :class="activeTab === 'tabaddwork' ? 'bg-white shadow dark:bg-navy-500 dark:text-navy-100' : 'hover:text-slate-800 focus:text-slate-800 dark:hover:text-navy-100 dark:focus:text-navy-100'" class="btn shrink-0 space-x-2 px-3 py-1.5 font-medium">
                                <i class="material-icons" style="font-size: 1.5rem;">add</i>
                                <span>Add Works</span>
                            </button>
                            <button @click="activeTab = 'tabservice'; editingWork = null" :class="activeTab === 'tabservice' ? 'bg-white shadow dark:bg-navy-500 dark:text-navy-100' : 'hover:text-slate-800 focus:text-slate-800 dark:hover:text-navy-100 dark:focus:text-navy-100'" class="btn shrink-0 space-x-2 px-3 py-1.5 font-medium">
                                <i class="material-icons" style="font-size: 1.5rem;">miscellaneous_services</i>
                                <span>Services</span>
                            </button>
                        </div>
                    </div>

                    <!-- ADD: This header appears only when editing -->
                    <h2 class="text-xl font-medium text-slate-800 dark:text-navy-50 lg:text-2xl pt-4" x-show="editingWork !== null" x-transition>
                        Edit Work
                    </h2>

                    <div class="tab-content pt-4">
                        <div x-show="activeTab === 'tabcontact' && editingWork === null"
                            x-transition:enter="transition-all duration-500 ease-in-out"
                            x-transition:enter-start="opacity-0 [transform:translate3d(1rem,0,0)]"
                            x-transition:enter-end="opacity-100 [transform:translate3d(0,0,0)]">
                            <div>
                                <div class="is-scrollbar-hidden min-w-full overflow-x-auto">
                                    <table class="is-zebra w-full text-left">
                                        <thead>
                                            <tr>
                                                <th class="bg-slate-200 px-4 py-3 font-semibold uppercase">No</th>
                                                <th class="bg-slate-200 px-4 py-3 font-semibold uppercase">Name</th>
                                                <th class="bg-slate-200 px-4 py-3 font-semibold uppercase">Email</th>
                                                <th class="bg-slate-200 px-4 py-3 font-semibold uppercase">Phone</th>
                                                <th class="bg-slate-200 px-4 py-3 font-semibold uppercase">Subject</th>
                                                <th class="bg-slate-200 px-4 py-3 font-semibold uppercase">Message</th>
                                                <th class="bg-slate-200 px-4 py-3 font-semibold uppercase">Date Created</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 1;
                                            if (!empty($data_list)) {
                                                foreach ($data_list as $list) { ?>
                                                    <tr>
                                                        <td class="px-4 py-3"><?php echo $i; ?></td>
                                                        <td class="px-4 py-3"><?php echo $list->name; ?></td>
                                                        <td class="px-4 py-3"><?php echo $list->email; ?></td>
                                                        <td class="px-4 py-3"><?php echo $list->phone; ?></td>
                                                        <td class="px-4 py-3"><?php echo $list->subject; ?></td>

                                                        <!-- Short message with click -->
                                                        <td class="px-4 py-3">
                                                            <span class="cursor-pointer text-blue-600 underline"
                                                                onclick="showMessage('<?php echo htmlspecialchars($list->messege, ENT_QUOTES); ?>')">
                                                                <?php echo strlen($list->messege) > 50 ? substr($list->messege, 0, 50) . '...' : $list->messege; ?>
                                                            </span>
                                                        </td>

                                                        <td class="px-4 py-3"><?php echo $list->data_created; ?></td>
                                                    </tr>
                                            <?php $i++;
                                                }
                                            } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Modal -->
                        <div id="messageModal"
                            class="fixed inset-0 hidden items-center justify-center bg-black bg-opacity-50 z-50"
                            onclick="closeMessage(event)">
                            <div class="bg-white p-6 rounded-lg max-w-2xl w-full max-h-[80vh] overflow-y-auto break-words"
                                onclick="event.stopPropagation()">
                                <h2 class="text-lg font-semibold mb-4">Full Message</h2>
                                <p id="modalMessage" class="text-gray-700 whitespace-pre-line break-words"></p>
                                <div class="mt-4 text-right">
                                    <button onclick="closeMessage()" class="px-4 py-2 bg-red-500 text-white rounded">Close</button>
                                </div>
                            </div>
                        </div>



                        <!-- CHANGE 3: Add '&& editingWork === null' to hide this panel when editing -->
                        <div x-show="activeTab === 'tabwork' && editingWork === null" x-transition:enter="transition-all duration-500 easy-in-out" x-transition:enter-start="opacity-0 [transform:translate3d(1rem,0,0)]" x-transition:enter-end="opacity-100 [transform:translate3d(0,0,0)]">
                            <div class="is-scrollbar-hidden min-w-full overflow-x-auto">
                                <table class="is-zebra w-full text-left">
                                    <thead>
                                        <tr>
                                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">No</th>
                                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Project Title</th>
                                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Client</th>
                                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Duration</th>
                                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Budget</th>
                                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Project Type</th>
                                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1;
                                        if (!empty($work_list)) {
                                            foreach ($work_list as $list) {
                                                // Determine the filter class and text based on the 'project_type'
                                                $filter_class = '';
                                                $project_type_text = '';
                                                if ($list->project_type == 1) {
                                                    $filter_class = 'design';
                                                    $project_type_text = 'Graphic Design';
                                                } elseif ($list->project_type == 2) {
                                                    $filter_class = 'dev';
                                                    $project_type_text = 'Web Development';
                                                } elseif ($list->project_type == 3) {
                                                    $filter_class = 'mobile';
                                                    $project_type_text = 'Mobile App';
                                                }
                                        ?>
                                                <tr>
                                                    <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo $i; ?></td>
                                                    <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo $list->title; ?></td>
                                                    <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo $list->client; ?> </td>
                                                    <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo $list->duration; ?></td>
                                                    <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo $list->budget; ?></td>
                                                    <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo $project_type_text; ?></td>
                                                    <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                                        <div class="flex space-x-2">
                                                            <!-- EDIT BUTTON -->
                                                            <button
                                                                @click="editingWork = <?php echo htmlspecialchars(json_encode($list), ENT_QUOTES, 'UTF-8'); ?>; activeTab = 'tabwork';"
                                                                class="btn h-8 w-8 p-0 text-info hover:bg-info/20 focus:bg-info/20 active:bg-info/25">
                                                                <i class="material-icons" style="font-size: 1.25rem;">edit</i>
                                                            </button>
                                                            <!-- DELETE BUTTON -->
                                                            <a href="<?php echo base_url('admin/delete_work/' . $list->id); ?>"
                                                                onclick="return confirm('Are you sure you want to delete this work?')"
                                                                class="btn h-8 w-8 p-0 text-error hover:bg-error/20 focus:bg-error/20 active:bg-error/25">
                                                                <i class="material-icons" style="font-size: 1.25rem;">delete</i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                        <?php
                                                $i++;
                                            }
                                        } ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- CHANGE 5: Add '&& editingWork === null' to hide this panel when editing -->
                        <div x-show="activeTab === 'tabaddwork' && editingWork === null" x-transition:enter="transition-all duration-500 easy-in-out" x-transition:enter-start="opacity-0 [transform:translate3d(1rem,0,0)]" x-transition:enter-end="opacity-100 [transform:translate3d(0,0,0)]">
                            <!-- This is your existing "Add Work" form. It's already perfect. -->
                            <div>
                                <div class="scrollable-container">
                                    <form action="<?php echo base_url() ?>admin/add_work" method="POST" enctype="multipart/form-data">
                                        <div class="my-7 h-px bg-slate-200 dark:bg-navy-500"></div>
                                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                                            <label class="block">
                                                <span>Project type</span>
                                                <select class="form-select mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:bg-navy-700 dark:hover:border-navy-400 dark:focus:border-accent" name="project_type">
                                                    <option value="1">Graphic design</option>
                                                    <option value="2">Web Devolopment</option>
                                                    <option value="3">Mobile apps</option>
                                                </select>
                                            </label>
                                            <label class="block"><span>Client name: </span><span class="relative mt-1.5 flex"><input class="form-input peer w-full rounded-full border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent" placeholder="Client name" type="text" name="client" /></span></label>
                                            <label class="block"><span>Duration of work: </span><span class="relative mt-1.5 flex"><input class="form-input peer w-full rounded-full border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent" placeholder="Duration of work" type="text" name="duration" /></span></label>
                                            <label class="block"><span>Budget of work:</span><span class="relative mt-1.5 flex"><input class="form-input peer w-full rounded-full border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent" placeholder="Budget of work" type="text" name="budget" /></span></label>
                                            <label class="block"><span>Tasks:</span><span class="relative mt-1.5 flex"><input class="form-input peer w-full rounded-full border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent" placeholder="Tasks" type="text" name="task" /></span></label>
                                            <label class="block"><span>URL of work: </span><span class="relative mt-1.5 flex"><input class="form-input peer w-full rounded-full border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent" placeholder="URL of work" type="text" name="url" /></span></label>
                                            <label class="block"><span>Title: </span><span class="relative mt-1.5 flex"><input class="form-input peer w-full rounded-full border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent" placeholder="Title of work" type="text" name="title" /></span></label>
                                            <label class="btn bg-slate-150 font-medium text-slate-800 hover:bg-slate-200 focus:bg-slate-200 active:bg-slate-200/80 dark:bg-navy-500 dark:text-navy-50 dark:hover:bg-navy-450 dark:focus:bg-navy-450 dark:active:bg-navy-450/90">
                                                <input tabindex="-1" type="file" class="pointer-events-none absolute inset-0 h-full w-full opacity-0" name="image" />
                                                <div class="flex items-center space-x-2">
                                                    <i class="material-icons">upload_file</i>
                                                    <span>Add image</span>
                                                </div>
                                            </label>
                                        </div>
                                        <br>
                                        <label class="block"><textarea rows="4" placeholder=" About Work" class="form-textarea w-full resize-none rounded-lg border border-slate-300 bg-transparent p-2.5 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent" name="about"></textarea></label>
                                        <br>
                                        <button class="btn bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">Submit</button>
                                        <div class="my-7 h-px bg-slate-200 dark:bg-navy-500"></div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- CHANGE 6: Add '&& editingWork === null' to hide this panel when editing -->
                        <div x-show="activeTab === 'tabservice' && editingWork === null" x-transition:enter="transition-all duration-500 easy-in-out" x-transition:enter-start="opacity-0 [transform:translate3d(1rem,0,0)]" x-transition:enter-end="opacity-100 [transform:translate3d(0,0,0)]">
                            <div>
                                <p>Pellentesque pulvinar, sapien eget fermentum sodales, felis lacus viverra magna, id pulvinar odio metus non enim. Ut id augue interdum, ultrices felis eu, tincidunt libero.</p>
                                <div class="flex space-x-2 pt-3"><a href="#" class="tag rounded-full border border-primary text-primary dark:border-accent-light dark:text-accent-light">Tag 1</a><a href="#" class="tag rounded-full border border-primary text-primary dark:border-accent-light dark:text-accent-light">Tag 2</a></div>
                                <p class="pt-3 text-xs text-slate-400 dark:text-navy-300">Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempore dolore non atque?</p>
                            </div>
                        </div>

                        <!-- ADD 7: This is the entire new EDIT FORM block. It only shows when 'editingWork' has data. -->
                        <div x-show="editingWork !== null" x-transition>
                            <div class="scrollable-container">
                                <form action="<?php echo base_url() ?>admin/update_work" method="POST" enctype="multipart/form-data">
                                    <!-- Hidden fields to pass the ID and old image name to the controller -->
                                    <input type="hidden" name="id" :value="editingWork.id">
                                    <input type="hidden" name="old_image" :value="editingWork.image">

                                    <div class="my-7 h-px bg-slate-200 dark:bg-navy-500"></div>
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                                        <label class="block">
                                            <span>Project type</span>
                                            <!-- x-model binds this select to the Alpine data -->
                                            <select class="form-select mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:bg-navy-700 dark:hover:border-navy-400 dark:focus:border-accent" name="project_type" x-model="editingWork.project_type">
                                                <option value="1">Graphic design</option>
                                                <option value="2">Web Devolopment</option>
                                                <option value="3">Mobile apps</option>
                                            </select>
                                        </label>

                                        <label class="block"><span>Client name: </span><span class="relative mt-1.5 flex"><input class="form-input peer w-full rounded-full border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent" placeholder="Client name" type="text" name="client" x-model="editingWork.client" /></span></label>
                                        <label class="block"><span>Duration of work: </span><span class="relative mt-1.5 flex"><input class="form-input peer w-full rounded-full border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent" placeholder="Duration of work" type="text" name="duration" x-model="editingWork.duration" /></span></label>
                                        <label class="block"><span>Budget of work:</span><span class="relative mt-1.5 flex"><input class="form-input peer w-full rounded-full border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent" placeholder="Budget of work" type="text" name="budget" x-model="editingWork.budget" /></span></label>
                                        <label class="block"><span>Tasks:</span><span class="relative mt-1.5 flex"><input class="form-input peer w-full rounded-full border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent" placeholder="Tasks" type="text" name="task" x-model="editingWork.task" /></span></label>
                                        <label class="block"><span>URL of work: </span><span class="relative mt-1.5 flex"><input class="form-input peer w-full rounded-full border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent" placeholder="URL of work" type="text" name="url" x-model="editingWork.url" /></span></label>
                                        <label class="block"><span>Title: </span><span class="relative mt-1.5 flex"><input class="form-input peer w-full rounded-full border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent" placeholder="Title of work" type="text" name="title" x-model="editingWork.title" /></span></label>
                                    </div>
                                    <br>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <label class="block">
                                            <span>About Work</span>
                                            <textarea rows="6" placeholder="About Work" class="form-textarea w-full resize-none rounded-lg border border-slate-300 bg-transparent p-2.5 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent" name="about" x-model="editingWork.about"></textarea>
                                        </label>
                                        <div>
                                            <label class="block">
                                                <span>Current Image</span>
                                                <!-- :src makes the image source dynamic based on the item being edited -->
                                                <img class="mt-1.5 h-24 w-auto rounded-lg object-cover" :src="'<?php echo base_url('uploads/works/'); ?>' + editingWork.image" alt="Current Image">
                                            </label>
                                            <label class="btn bg-slate-150 font-medium text-slate-800 hover:bg-slate-200 focus:bg-slate-200 active:bg-slate-200/80 dark:bg-navy-500 dark:text-navy-50 dark:hover:bg-navy-450 dark:focus:bg-navy-450 dark:active:bg-navy-450/90 mt-4">
                                                <input tabindex="-1" type="file" class="pointer-events-none absolute inset-0 h-full w-full opacity-0" name="image" />
                                                <div class="flex items-center space-x-2">
                                                    <i class="material-icons">upload_file</i>
                                                    <span>Change Image (Optional)</span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="flex justify-end space-x-2">
                                        <!-- The Cancel button clears the 'editingWork' state, hiding the form -->
                                        <button @click.prevent="editingWork = null" class="btn bg-slate-200 font-medium text-slate-800 hover:bg-slate-300 active:bg-slate-300/80">Cancel</button>
                                        <!-- The submit button for the update form -->
                                        <button class="btn bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">Update Work</button>
                                    </div>
                                    <div class="my-7 h-px bg-slate-200 dark:bg-navy-500"></div>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </nav>
    </div>

    <div id="x-teleport-target"></div>


    <script>
        function showMessage(msg) {
            document.getElementById('modalMessage').textContent = msg; // safer for long text
            let modal = document.getElementById('messageModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeMessage(e) {
            if (!e || e.target.id === 'messageModal') {
                let modal = document.getElementById('messageModal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }
    </script>

    <script>
        window.addEventListener("DOMContentLoaded", () => Alpine.start());
    </script>
    <script src="<?php echo base_url() ?>assets/js/app.js"></script>
    <script>
        localStorage.getItem("_x_darkMode_on") === "true" &&
            document.documentElement.classList.add("dark");
    </script>

</body>

</html>