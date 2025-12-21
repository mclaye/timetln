<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeLivewireCrud extends Command
{
    protected $signature = 'make:livewire-crud {model} {--fields=}';
    protected $description = 'Generate a complete Livewire 3 CRUD for a model';

    public function handle()
    {
        $model = $this->argument('model');
        $fields = $this->option('fields');

        // Si pas de fields, demander interactivement
        if (!$fields) {
            $this->info("No fields specified. Using default: name:string,description:text");
            $fields = 'name:string,description:text';

            if ($this->confirm('Do you want to specify custom fields?', false)) {
                $fields = $this->ask('Enter fields (format: name:type,email:string,age:integer)', 'name:string,description:text');
            }
        }

        $this->info("🚀 Generating CRUD for {$model}...");
        $this->newLine();

        // Parse fields
        $parsedFields = $this->parseFields($fields);

        // Generate files
        $this->info("📝 Generating component...");
        $this->generateComponent($model, $parsedFields);

        $this->info("📝 Generating views...");
        $this->generateView($model, $parsedFields);
        $this->generateFormView($model, $parsedFields);

        $this->info("📝 Checking layout...");
        $this->ensureLayoutExists();

        $this->newLine();
        $this->info("✅ CRUD generated successfully!");
        $this->newLine();

        $this->info("📁 Files created:");
        $this->line("   • app/Livewire/" . Str::plural($model) . ".php");
        $this->line("   • resources/views/livewire/" . Str::kebab(Str::plural($model)) . ".blade.php");
        $this->line("   • resources/views/livewire/" . Str::kebab(Str::plural($model)) . "-form.blade.php");

        $this->newLine();
        $this->info("📋 Next steps:");
        $this->line("   1. Add this route to routes/web.php:");
        $this->warn("      Route::get('/" . Str::kebab(Str::plural($model)) . "', App\\Livewire\\" . Str::plural($model) . "::class);");
        $this->newLine();
        $this->line("   2. Make sure your {$model} model has fillable fields:");
        $fillableFields = collect($parsedFields)->pluck('name')->map(fn($f) => "'{$f}'")->implode(', ');
        $this->warn("      protected \$fillable = [{$fillableFields}];");
        $this->newLine();
        $this->line("   3. Visit: http://your-domain/" . Str::kebab(Str::plural($model)));

        return Command::SUCCESS;
    }

    protected function parseFields($fields)
    {
        $parsed = [];
        foreach (explode(',', $fields) as $field) {
            [$name, $type] = explode(':', $field);
            $parsed[] = ['name' => trim($name), 'type' => trim($type)];
        }
        return $parsed;
    }

    protected function generateComponent($model, $fields)
    {
        $pluralModel = Str::plural($model);
        $modelVariable = Str::camel($model);
        $tableName = Str::snake(Str::plural($model));

        $properties = '';
        $rules = [];
        $resetFields = [];

        foreach ($fields as $field) {
            $properties .= "    public \${$field['name']} = '';\n";
            $rules[] = "'{$field['name']}' => 'required'";
            $resetFields[] = "\$this->{$field['name']} = ''";
        }

        $rulesString = implode(",\n            ", $rules);
        $resetString = implode(";\n        ", $resetFields);

        $component = <<<PHP
<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Rule;
use App\Models\\{$model};

#[Title('{$pluralModel}')]
class {$pluralModel} extends Component
{
    use WithPagination;

    public \$search = '';
    public \${$modelVariable}Id = null;
    public \$isEditing = false;
    public \$showModal = false;

{$properties}

    protected function rules()
    {
        return [
            {$rulesString}
        ];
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
        \${$modelVariable} = {$model}::findOrFail(\$id);

        \$this->{$modelVariable}Id = \${$modelVariable}->id;
PHP;

        foreach ($fields as $field) {
            $component .= "\n        \$this->{$field['name']} = \${$modelVariable}->{$field['name']};";
        }

        $component .= <<<PHP


        \$this->showModal = true;
    }

    public function save()
    {
        \$this->validate();

        if (\$this->isEditing) {
            \${$modelVariable} = {$model}::findOrFail(\$this->{$modelVariable}Id);
            \${$modelVariable}->update([
PHP;

        foreach ($fields as $field) {
            $component .= "\n                '{$field['name']}' => \$this->{$field['name']},";
        }

        $component .= <<<PHP

            ]);
            session()->flash('message', '{$model} updated successfully.');
        } else {
            {$model}::create([
PHP;

        foreach ($fields as $field) {
            $component .= "\n                '{$field['name']}' => \$this->{$field['name']},";
        }

        $component .= <<<PHP

            ]);
            session()->flash('message', '{$model} created successfully.');
        }

        \$this->closeModal();
    }

    public function delete(\$id)
    {
        {$model}::findOrFail(\$id)->delete();
        session()->flash('message', '{$model} deleted successfully.');
    }

    public function closeModal()
    {
        \$this->showModal = false;
        \$this->resetForm();
    }

    protected function resetForm()
    {
        {$resetString};
        \$this->{$modelVariable}Id = null;
        \$this->resetErrorBag();
    }

    public function updatingSearch()
    {
        \$this->resetPage();
    }

    public function render()
    {
        return view('livewire.{$tableName}', [
            'items' => {$model}::where(function(\$query) {
                \$query->where('id', 'like', '%' . \$this->search . '%');
            })
            ->latest()
            ->paginate(10)
        ]);
    }
}
PHP;

        $path = app_path("Livewire/{$pluralModel}.php");
        File::ensureDirectoryExists(app_path('Livewire'));
        File::put($path, $component);
    }

    protected function generateView($model, $fields)
    {
        $tableName = Str::snake(Str::plural($model));
        $pluralTitle = Str::plural($model);

        $tableHeaders = '';
        $tableRows = '';

        foreach ($fields as $field) {
            $tableHeaders .= "                <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">" . Str::title($field['name']) . "</th>\n";
            $tableRows .= "                    <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-900\">{{ \$item->{$field['name']} }}</td>\n";
        }

        $view = <<<BLADE
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">{$pluralTitle}</h2>
                    <button wire:click="create" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Add New
                    </button>
                </div>

                <!-- Flash Message -->
                @if (session()->has('message'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('message') }}
                    </div>
                @endif

                <!-- Search -->
                <div class="mb-4">
                    <input wire:model.live="search" type="text" placeholder="Search..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
{$tableHeaders}                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse(\$items as \$item)
                                <tr>
{$tableRows}                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button wire:click="edit({{ \$item->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                        <button wire:click="delete({{ \$item->id }})" wire:confirm="Are you sure?" class="text-red-600 hover:text-red-900">Delete</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="100" class="px-6 py-4 text-center text-gray-500">No records found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ \$items->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    @if(\$showModal)
        @include('livewire.{$tableName}-form')
    @endif
</div>
BLADE;

        $path = resource_path("views/livewire/{$tableName}.blade.php");
        File::ensureDirectoryExists(resource_path('views/livewire'));
        File::put($path, $view);
    }

    protected function generateFormView($model, $fields)
    {
        $tableName = Str::snake(Str::plural($model));

        $formFields = '';
        foreach ($fields as $field) {
            $inputType = $field['type'] === 'text' ? 'textarea' : 'input';
            $inputAttrs = $field['type'] === 'text' ? 'rows="3"' : 'type="text"';

            if ($inputType === 'textarea') {
                $formFields .= <<<BLADE

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">{$field['name']}</label>
            <textarea wire:model="{$field['name']}" {$inputAttrs} class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('{$field['name']}') border-red-500 @enderror"></textarea>
            @error('{$field['name']}') <span class="text-red-500 text-xs">{{ \$message }}</span> @enderror
        </div>
BLADE;
            } else {
                $formFields .= <<<BLADE

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">{$field['name']}</label>
            <input wire:model="{$field['name']}" {$inputAttrs} class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('{$field['name']}') border-red-500 @enderror">
            @error('{$field['name']}') <span class="text-red-500 text-xs">{{ \$message }}</span> @enderror
        </div>
BLADE;
            }
        }

        $form = <<<BLADE
<div class="fixed z-10 inset-0 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" wire:click="closeModal">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>

        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form wire:submit="save">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        {{ \$isEditing ? 'Edit' : 'Create' }} {$model}
                    </h3>
{$formFields}
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                        {{ \$isEditing ? 'Update' : 'Create' }}
                    </button>
                    <button type="button" wire:click="closeModal" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
BLADE;

        $path = resource_path("views/livewire/{$tableName}-form.blade.php");
        File::put($path, $form);
    }

    protected function ensureLayoutExists()
    {
        $layoutPath = resource_path('views/components/layouts/app.blade.php');

        if (File::exists($layoutPath)) {
            $this->info("   Layout already exists ✓");
            return;
        }

        // Créer le dossier si nécessaire
        File::ensureDirectoryExists(resource_path('views/components/layouts'));

        $layout = <<<'BLADE'
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Page Title' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="antialiased bg-gray-50">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="/" class="text-xl font-bold text-gray-800">
                            My Application
                        </a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="/" class="text-gray-600 hover:text-gray-900">Home</a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 mt-12">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <p class="text-center text-gray-500 text-sm">
                    © {{ date('Y') }} My Application. All rights reserved.
                </p>
            </div>
        </footer>
    </div>

    @livewireScripts
</body>
</html>
BLADE;

        File::put($layoutPath, $layout);
        $this->info("   Layout created at: resources/views/components/layouts/app.blade.php ✓");
    }
}
