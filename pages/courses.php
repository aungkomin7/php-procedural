<?php includes("header"); ?>

<div class="container mx-auto px-4 py-8">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                Courses
            </h1>
            <p class="text-slate-500 mt-2">
                Manage all courses from one place.
            </p>
        </div>

        <a
            href="<?= url('/courses/create') ?>"
            class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            Add Course
        </a>
    </div>

    <?php if (empty($courses)): ?>

        <div class="bg-white border border-slate-200 rounded-xl p-12 text-center">
            <h2 class="text-xl font-semibold text-slate-700">
                No courses found
            </h2>
            <p class="text-slate-500 mt-2">
                Create your first course to get started.
            </p>
        </div>

    <?php else: ?>

        <div class="overflow-hidden bg-white border border-slate-200 rounded-xl shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full">

                    <thead class="bg-slate-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">
                                ID
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">
                                Title
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">
                                Level
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">
                                Price
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">
                                Duration
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">
                                Status
                            </th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-slate-700">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">

                        <?php foreach ($courses as $course): ?>

                            <tr class="hover:bg-slate-50">

                                <td class="px-6 py-4">
                                    <?= $course['id'] ?>
                                </td>

                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-medium text-slate-800">
                                            <?= htmlspecialchars($course['title']) ?>
                                        </p>

                                        <p class="text-sm text-slate-500">
                                            <?= htmlspecialchars($course['slug']) ?>
                                        </p>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                                        <?= ucfirst($course['level']) ?>
                                    </span>
                                </td>

                                <td class="px-6 py-4 font-medium text-green-600">
                                    $<?= number_format($course['price'], 2) ?>
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    <?= (int) $course['duration'] ?> mins
                                </td>

                                <td class="px-6 py-4">
                                    <?php if ($course['is_published']): ?>
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                            Published
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                                            Draft
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a
                                            href="<?= url('/courses/show?id=' . $course['id']) ?>"
                                            class="px-3 py-2 text-sm rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200">
                                            View
                                        </a>

                                        <a
                                            href="<?= url('/courses/edit?id=' . $course['id']) ?>"
                                            class="px-3 py-2 text-sm rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200">
                                            Edit
                                        </a>

                                        <div
                                            class="inline">


                                            <a
                                                href="<?= url("/course-delete",["id" => $course['id']]) ?>"
                                                class="px-3 py-2 text-sm rounded-lg bg-red-100 text-red-700 hover:bg-red-200">
                                                Delete
                                            </a>
                                        </div>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>
            </div>
        </div>

    <?php endif; ?>

</div>

<?php includes("footer"); ?>