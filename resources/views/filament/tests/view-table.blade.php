<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
@php($model = $entry->getRecord())
<div class="overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            <tr>
                <th
                    class="bg-gray-50 dark:bg-gray-800 px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-200 w-48">
                    Title
                </th>
                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                    {{ $model->title }}
                </td>
            </tr>
            <tr>
                <th
                    class="bg-gray-50 dark:bg-gray-800 px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-200">
                    Created at
                </th>
                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                    {{ $model->created_at?->format('M j, Y H:i:s') }}
                </td>
            </tr>
            <tr>
                <th
                    class="bg-gray-50 dark:bg-gray-800 px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 dark:text-gray-200">
                    Updated at
                </th>
                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                    {{ $model->updated_at?->format('M j, Y H:i:s') }}
                </td>
            </tr>
        </tbody>
    </table>
</div>
