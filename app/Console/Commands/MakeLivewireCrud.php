<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeLivewireCrud extends Command
{
    protected $signature = 'make:livewire-crud {model} {--fields=} {--has-many=}';
    protected $description = 'Generate complete Livewire 3 CRUD with relations, filters, validation';

    public function handle()
    {
        $model = $this->argument('model');
        $fields = $this->option('fields');

        if (!$fields) {
            $this->error("--fields option is required");
            return Command::FAILURE;
        }

        $this->info("🚀 Generating CRUD for {$model}...");

        $parsedFields = $this->parseFields($fields);
        $belongsTo = collect($parsedFields)->filter(fn($f) => $f['relation'] === 'belongsTo')->values()->toArray();
        $hasMany = $this->option('has-many') ? explode(',', $this->option('has-many')) : [];

        $this->generateComponent($model, $parsedFields, $belongsTo, $hasMany);
        $this->generateView($model, $parsedFields, $belongsTo, $hasMany);
        $this->generateFormView($model, $parsedFields, $belongsTo);
        $this->ensureLayoutExists();
        $this->addRouteIfNeeded($model);

        $this->newLine();
        $this->info("✅ CRUD generated successfully!");
        $this->displaySummary($model);

        return Command::SUCCESS;
    }

    protected function parseFields($fields)
    {
        $parsed = [];
        foreach (explode(',', $fields) as $field) {
            $parts = array_map('trim', explode(':', $field));

            $fieldData = [
                'name' => $parts[0],
                'type' => $parts[1] ?? 'string',
                'relation' => null,
                'related_model' => null,
                'options' => [],
            ];

            if (isset($parts[2]) && $parts[1] === 'belongsTo') {
                $fieldData['relation'] = 'belongsTo';
                $fieldData['related_model'] = $parts[2];
            } elseif ($parts[1] === 'select' && isset($parts[2])) {
                $fieldData['type'] = 'select';
                $fieldData['options'] = array_slice($parts, 2);
            }

            $parsed[] = $fieldData;
        }
        return $parsed;
    }

    protected function generateComponent($model, $fields, $belongsTo, $hasMany)
    {
        $pluralModel = Str::plural($model);
        $modelVariable = Str::camel($model);

        $properties = "    public \$search = '';\n";

        foreach ($belongsTo as $rel) {
            $filterName = 'filter' . Str::studly(str_replace('_id', '', $rel['name']));
            $properties .= "    public \${$filterName} = '';\n";
        }

        if (!empty($hasMany)) {
            $properties .= "    public \$showChildrenFor = null;\n";
        }

        $properties .= "    public \${$modelVariable}Id = null;\n";
        $properties .= "    public \$isEditing = false;\n";
        $properties .= "    public \$showModal = false;\n\n";

        $rules = [];
        $resetFields = [];

        foreach ($fields as $field) {
            if ($field['relation'] === 'belongsTo') {
                $properties .= "    public \${$field['name']} = null;\n";
                $rules[] = "'{$field['name']}' => 'nullable'";
                $resetFields[] = "\$this->{$field['name']} = null";
            } else {
                $properties .= "    public \${$field['name']} = '';\n";
                $rules[] = "'{$field['name']}' => 'required'";
                $resetFields[] = "\$this->{$field['name']} = ''";
            }
        }

        $relatedProps = '';
        foreach ($belongsTo as $rel) {
            $var = Str::plural(Str::camel($rel['related_model']));
            $relatedProps .= "    public \${$var} = [];\n";
        }

        $rulesStr = implode(",\n            ", $rules);
        $resetStr = implode(";\n        ", $resetFields);

        $useStatements = "use App\Models\\{$model};";
        foreach ($belongsTo as $rel) {
            $useStatements .= "\nuse App\Models\\{$rel['related_model']};";
        }
        foreach ($hasMany as $child) {
            $useStatements .= "\nuse App\Models\\{$child};";
        }

        $loadRelated = '';
        foreach ($belongsTo as $rel) {
            $var = Str::plural(Str::camel($rel['related_model']));
            $loadRelated .= "\n        \$this->{$var} = {$rel['related_model']}::all();";
        }

        $withRelations = [];
        foreach ($belongsTo as $rel) {
            $withRelations[] = "'" . Str::camel(str_replace('_id', '', $rel['name'])) . "'";
        }
        foreach ($hasMany as $child) {
            $withRelations[] = "'" . Str::camel(Str::plural($child)) . "'";
        }
        $withStr = !empty($withRelations) ? implode(', ', $withRelations) : '';

        $editAssignments = '';
        foreach ($fields as $field) {
            $editAssignments .= "\n        \$this->{$field['name']} = \${$modelVariable}->{$field['name']};";
        }

        $dataArray = '';
        foreach ($fields as $field) {
            $dataArray .= "\n            '{$field['name']}' => \$this->{$field['name']},";
        }

        $filterUpdating = '';
        foreach ($belongsTo as $rel) {
            $filterName = 'filter' . Str::studly(str_replace('_id', '', $rel['name']));
            $filterUpdating .= "\n    public function updating{$filterName}() { \$this->resetPage(); }";
        }

        $clearFilters = "\$this->search = '';";
        foreach ($belongsTo as $rel) {
            $filterName = 'filter' . Str::studly(str_replace('_id', '', $rel['name']));
            $clearFilters .= "\n        \$this->{$filterName} = '';";
        }

        $searchFields = '';
        foreach ($fields as $field) {
            if ($field['relation'] === null && in_array($field['type'], ['string', 'text', 'email'])) {
                $searchFields .= "\n                    ->orWhere('{$field['name']}', 'like', '%' . \$this->search . '%');";
            }
        }

        $filterQueries = '';
        foreach ($belongsTo as $rel) {
            $filterName = 'filter' . Str::studly(str_replace('_id', '', $rel['name']));
            $filterQueries .= "\n        if (\$this->{$filterName}) { \$query->where('{$rel['name']}', \$this->{$filterName}); }";
        }

        $toggleChildren = !empty($hasMany) ? "\n    public function toggleChildren(\$id) { \$this->showChildrenFor = \$this->showChildrenFor === \$id ? null : \$id; }" : '';

        $component = <<<PHP
<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
{$useStatements}
use Illuminate\Support\Facades\DB;

#[Title('{$pluralModel}')]
class {$pluralModel} extends Component
{
    use WithPagination;

{$properties}{$relatedProps}

    protected function rules()
    {
        return [
            {$rulesStr}
        ];
    }

    public function mount()
    {
        \$this->loadRelatedData();
    }

    protected function loadRelatedData()
    {{$loadRelated}
    }

    public function create()
    {
        \$this->resetForm();
        \$this->isEditing = false;
        \$this->showModal = true;
    }

    public function edit(\$id)
    {
        \$this->resetForm();
        \$this->isEditing = true;
        \${$modelVariable} = {$model}::with([{$withStr}])->findOrFail(\$id);
        \$this->{$modelVariable}Id = \${$modelVariable}->id;{$editAssignments}
        \$this->showModal = true;
    }

    public function save()
    {
        \$this->validate();

        try {
            DB::beginTransaction();
            \$data = [{$dataArray}
            ];

            if (\$this->isEditing) {
                {$model}::findOrFail(\$this->{$modelVariable}Id)->update(\$data);
                session()->flash('message', '{$model} updated successfully.');
            } else {
                {$model}::create(\$data);
                session()->flash('message', '{$model} created successfully.');
            }

            DB::commit();
            \$this->closeModal();
            \$this->resetPage();
        } catch (\Exception \$e) {
            DB::rollBack();
            session()->flash('error', 'Error: ' . \$e->getMessage());
        }
    }

    public function delete(\$id)
    {
        try {
            {$model}::findOrFail(\$id)->delete();
            session()->flash('message', '{$model} deleted successfully.');
        } catch (\Exception \$e) {
            session()->flash('error', 'Error deleting.');
        }
    }
{$toggleChildren}

    public function closeModal()
    {
        \$this->showModal = false;
        \$this->resetForm();
    }

    protected function resetForm()
    {
        {$resetStr};
        \$this->{$modelVariable}Id = null;
        \$this->resetErrorBag();
    }

    public function updatingSearch() { \$this->resetPage(); }
{$filterUpdating}

    public function clearFilters()
    {
        {$clearFilters};
        \$this->resetPage();
    }

    public function render()
    {
        \$query = {$model}::with([{$withStr}]);

        if (\$this->search) {
            \$query->where(function(\$q) {
                \$q->where('id', 'like', '%' . \$this->search . '%'){$searchFields};
            });
        }
{$filterQueries}

        return view('livewire.{$this->getViewName($model)}', [
            'items' => \$query->latest()->paginate(15)
        ]);
    }
}
PHP;

        File::ensureDirectoryExists(app_path('Livewire'));
        File::put(app_path("Livewire/{$pluralModel}.php"), $component);
    }

    protected function generateView($model, $fields, $belongsTo, $hasMany)
    {
        $viewName = $this->getViewName($model);
        $title = Str::plural($model);

        $headers = '';
        $rows = '';

        foreach ($fields as $field) {
            if ($field['relation'] === 'belongsTo') {
                $rel = Str::camel(str_replace('_id', '', $field['name']));
                $label = Str::title(str_replace('_id', '', $field['name']));
                $headers .= "                <th class=\"px-6 py-3 text-xs font-medium text-gray-500 uppercase\">{$label}</th>\n";
                $rows .= "                    <td class=\"px-6 py-4 text-sm\">{{ \$item->{$rel}->name ?? '-' }}</td>\n";
            } else {
                $headers .= "                <th class=\"px-6 py-3 text-xs font-medium text-gray-500 uppercase\">" . Str::title($field['name']) . "</th>\n";
                $rows .= "                    <td class=\"px-6 py-4 text-sm\">{{ \$item->{$field['name']} }}</td>\n";
            }
        }

        $filters = '';
        if (!empty($belongsTo)) {
            $filters = "<div class=\"grid grid-cols-" . (count($belongsTo) + 1) . " gap-4 mb-4\">\n";
            foreach ($belongsTo as $rel) {
                $var = Str::plural(Str::camel($rel['related_model']));
                $filterName = 'filter' . Str::studly(str_replace('_id', '', $rel['name']));
                $label = Str::title(str_replace('_id', '', $rel['name']));
                $filters .= "    <div>\n        <select wire:model.live=\"{$filterName}\" class=\"w-full px-3 py-2 border rounded\">\n            <option value=\"\">All {$label}s</option>\n            @foreach(\${$var} as \$item)\n                <option value=\"{{ \$item->id }}\">{{ \$item->name }}</option>\n            @endforeach\n        </select>\n    </div>\n";
            }
            $filters .= "    <div><button wire:click=\"clearFilters\" class=\"w-full px-4 py-2 bg-gray-200 rounded\">Clear</button></div>\n</div>\n";
        }

        $childrenCol = '';
        $childrenRow = '';
        if (!empty($hasMany)) {
            $child = $hasMany[0];
            $childRel = Str::camel(Str::plural($child));
            $headers = "                <th class=\"px-6 py-3 text-xs font-medium text-gray-500 uppercase\">Children</th>\n" . $headers;
            $childrenCol = "                    <td class=\"px-6 py-4 text-sm\">\n                        @if(\$item->{$childRel}->count())\n                            <button wire:click=\"toggleChildren({{ \$item->id }})\" class=\"text-blue-600\">{{ \$showChildrenFor === \$item->id ? '▼' : '▶' }} {{ \$item->{$childRel}->count() }}</button>\n                        @endif\n                    </td>\n";
            $childrenRow = "@if(\$showChildrenFor === \$item->id)\n<tr class=\"bg-blue-50\"><td colspan=\"100\" class=\"p-4\">@foreach(\$item->{$childRel} as \$child)<div class=\"bg-white p-2 mb-2 rounded\">{{ \$child->name ?? \$child->id }}</div>@endforeach</td></tr>\n@endif";
        }

        $view = <<<BLADE
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between mb-6">
                <h2 class="text-2xl font-bold">{$title}</h2>
                <button wire:click="create" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Add New</button>
            </div>

            @if(session('message'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('message') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
            @endif

            <input wire:model.live="search" type="text" placeholder="Search..." class="w-full px-4 py-2 border rounded mb-4">

            {$filters}

            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
{$headers}                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y">
                    @forelse(\$items as \$item)
                        <tr>
{$childrenCol}{$rows}                    <td class="px-6 py-4 text-sm">
                                <button wire:click="edit({{ \$item->id }})" class="text-blue-600 mr-2">Edit</button>
                                <button wire:click="delete({{ \$item->id }})" wire:confirm="Sure?" class="text-red-600">Delete</button>
                            </td>
                        </tr>
                        {$childrenRow}
                    @empty
                        <tr><td colspan="100" class="text-center py-4 text-gray-500">No records</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">{{ \$items->links() }}</div>
        </div>
    </div>

    @if(\$showModal)
        @include('livewire.{$viewName}-form')
    @endif
</div>
BLADE;

        File::ensureDirectoryExists(resource_path('views/livewire'));
        File::put(resource_path("views/livewire/{$viewName}.blade.php"), $view);
    }

    protected function generateFormView($model, $fields, $belongsTo)
    {
        $viewName = $this->getViewName($model);
        $formFields = '';

        foreach ($fields as $field) {
            if ($field['relation'] === 'belongsTo') {
                $var = Str::plural(Str::camel($field['related_model']));
                $label = Str::title(str_replace('_id', '', $field['name']));
                $formFields .= "<div class=\"mb-4\">\n    <label class=\"block text-sm font-bold mb-2\">{$label}</label>\n    <select wire:model=\"{$field['name']}\" class=\"w-full px-3 py-2 border rounded\">\n        <option value=\"\">Select {$label}</option>\n        @foreach(\${$var} as \$item)\n            <option value=\"{{ \$item->id }}\">{{ \$item->name }}</option>\n        @endforeach\n    </select>\n    @error('{$field['name']}') <span class=\"text-red-500 text-xs\">{{ \$message }}</span> @enderror\n</div>\n";
            } elseif ($field['type'] === 'select') {
                $formFields .= "<div class=\"mb-4\">\n    <label class=\"block text-sm font-bold mb-2\">{$field['name']}</label>\n    <select wire:model=\"{$field['name']}\" class=\"w-full px-3 py-2 border rounded\">\n        <option value=\"\">Select</option>\n";
                foreach ($field['options'] as $opt) {
                    $formFields .= "        <option value=\"{$opt}\">{$opt}</option>\n";
                }
                $formFields .= "    </select>\n    @error('{$field['name']}') <span class=\"text-red-500 text-xs\">{{ \$message }}</span> @enderror\n</div>\n";
            } elseif ($field['type'] === 'text') {
                $formFields .= "<div class=\"mb-4\">\n    <label class=\"block text-sm font-bold mb-2\">{$field['name']}</label>\n    <textarea wire:model=\"{$field['name']}\" rows=\"3\" class=\"w-full px-3 py-2 border rounded\"></textarea>\n    @error('{$field['name']}') <span class=\"text-red-500 text-xs\">{{ \$message }}</span> @enderror\n</div>\n";
            } else {
                $type = in_array($field['type'], ['email', 'number', 'date', 'datetime']) ? $field['type'] : 'text';
                if ($field['type'] === 'datetime') $type = 'datetime-local';
                $formFields .= "<div class=\"mb-4\">\n    <label class=\"block text-sm font-bold mb-2\">{$field['name']}</label>\n    <input wire:model=\"{$field['name']}\" type=\"{$type}\" class=\"w-full px-3 py-2 border rounded\">\n    @error('{$field['name']}') <span class=\"text-red-500 text-xs\">{{ \$message }}</span> @enderror\n</div>\n";
            }
        }

        $form = <<<BLADE
<div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-lg w-full">
        <h3 class="text-lg font-bold mb-4">{{ \$isEditing ? 'Edit' : 'Create' }} {$model}</h3>
        <form wire:submit="save">
{$formFields}
            <div class="flex justify-end space-x-2">
                <button type="button" wire:click="closeModal" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">{{ \$isEditing ? 'Update' : 'Create' }}</button>
            </div>
        </form>
    </div>
</div>
BLADE;

        File::put(resource_path("views/livewire/{$viewName}-form.blade.php"), $form);
    }

    protected function ensureLayoutExists()
    {
        $layoutPath = resource_path('views/components/layouts/app.blade.php');
        if (File::exists($layoutPath)) return;

        File::ensureDirectoryExists(dirname($layoutPath));
        File::put($layoutPath, <<<'BLADE'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'App' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <h1 class="text-xl font-bold">My App</h1>
        </div>
    </nav>
    <main>{{ $slot }}</main>
    @livewireScripts
</body>
</html>
BLADE
        );
    }

    protected function addRouteIfNeeded($model)
    {
        $pluralModel = Str::plural($model);
        $path = Str::kebab($pluralModel);
        $routesFile = base_path('routes/web.php');
        $content = File::get($routesFile);

        if (str_contains($content, $pluralModel)) return;

        if (!$this->confirm("Add route?", true)) return;

        $use = "use App\\Livewire\\{$pluralModel};";
        if (!str_contains($content, $use)) {
            $content = preg_replace('/^(<\?php\n)/m', "$1\n{$use}\n", $content);
        }

        $content .= "\nRoute::get('/{$path}', {$pluralModel}::class);";
        File::put($routesFile, $content);
    }

    protected function getViewName($model)
    {
        return Str::kebab(Str::plural($model));
    }

    protected function displaySummary($model)
    {
        $plural = Str::plural($model);
        $path = Str::kebab($plural);
        $this->info("📁 Files: app/Livewire/{$plural}.php");
        $this->info("🌐 URL: http://localhost:8000/{$path}");
    }
}
