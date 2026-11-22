## CrudAdmin

CrudAdmin generates the administration, the forms, the validation and the database of a Laravel application from admin models. An admin model is an Eloquent model extending `Admin\Eloquent\AdminModel` with extra parameters.

### Rules

- Create admin models with `php artisan admin:model Name`, do not write the class by hand. Use the other generators too (`admin:button`, `admin:rule`, `admin:guard`, `admin:module`, `admin:layout`, `admin:component`, `admin:request`, `admin:export`).
- The database follows the `fields()` of admin models. Never write Laravel migrations for tables of admin models. Run `php artisan admin:migrate` after every change of fields or of parameters which create columns.
- Do not write relation methods, `$fillable` or `$casts` for fields. CrudAdmin builds them from the fields; calling a method named after the related model binds the relation, e.g. `$article->gallery`.
- Prefer the string notation of fields: parameters separated by `|`, mixed with Laravel validation rules. CrudAdmin parameters are camelCase (`columnVisible`, `decimalLength`), validation rules snake_case (`required_if`, `date_format`). snake_case names of CrudAdmin parameters (`column_visible`) are from older versions and do nothing.
- Labels (`$name`, `$title`, field `name`, `title`, `placeholder`) are literal gettext source messages, not Laravel translation keys.
- Inside an admin model `$this->name` and `$this->title` are model parameters. Read a column with the same name through `$this->getAttribute('name')`.
- Rules deciding which rows an administrator may access (tenant, warehouse, owner) go into `scopeAdminAccess($query)` of the model or of a guard, never into `scopeAdminRows()`, a controller or the frontend. `scopeAdminRows()` only shapes the table (joins, sums). Never read rows of an administration request with `withoutGlobalScopes()`; child models of `$belongsToModel` inherit the rules of their parents. A restriction of administrators to a tenant (warehouse, company, school) in the whole administration is an access guard (`php artisan admin:guard Name --access`, a class extending `AdminAccessGuard`) in `$guards` of the tenant model: never remove or unregister one, write its security test in `tests/Feature/Access`, never put `scopeAdminAccess()` into a plain guard, let it always add its condition and decide for whom the guard applies in `isActive($admin)`, and mark the relation field of a new model leading to the tenant (or to a model restricted by it) with `inheritAccess`; child models of `$belongsToModel` inherit on their own. Read "Data access" in the `crudadmin-models` skill before adding a model to an application with restricted administrators.
- Before using a parameter, field type or helper, read the matching `crudadmin-*` skill. Do not guess parameter names from other admin panels.
- Admin Vue components (fields, layouts, buttons, columns) reuse the markup and the global components of the administration. Publish the demo of all of them with `php artisan vendor:publish --tag=admin.demo` and copy patterns from `resources/js/demo/DemoComponents.vue`; read the `crudadmin-frontend` skill first.
- Frontends (Nuxt, Ionic, Vue) get their data through the bootstrap request and `autoAjax()->store()`, bound into Pinia stores by the `@crudadmin/helpers` npm package. Read the `crudadmin-development` skill before adding a bootstrap section, a response for a frontend or a frontend store.

@verbatim
<code-snippet name="Admin model with fields" lang="php">
namespace App\Models;

use Admin\Eloquent\AdminModel;

class Article extends AdminModel
{
    protected $name = 'Articles';

    public function fields()
    {
        return [
            'name' => 'name:Name|required|max:90',
            'category' => 'name:Category|belongsTo:categories,name|required',
            'content' => 'name:Content|type:editor',
            'image' => 'name:Image|image',
        ];
    }
}
</code-snippet>
@endverbatim
