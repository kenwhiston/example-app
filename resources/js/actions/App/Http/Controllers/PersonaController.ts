import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\PersonaController::create
* @see app/Http/Controllers/PersonaController.php:10
* @route '/personas'
*/
const create92cf4b641ae77b3def4d4581fcf47044 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create92cf4b641ae77b3def4d4581fcf47044.url(options),
    method: 'get',
})

create92cf4b641ae77b3def4d4581fcf47044.definition = {
    methods: ["get","head"],
    url: '/personas',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\PersonaController::create
* @see app/Http/Controllers/PersonaController.php:10
* @route '/personas'
*/
create92cf4b641ae77b3def4d4581fcf47044.url = (options?: RouteQueryOptions) => {
    return create92cf4b641ae77b3def4d4581fcf47044.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\PersonaController::create
* @see app/Http/Controllers/PersonaController.php:10
* @route '/personas'
*/
create92cf4b641ae77b3def4d4581fcf47044.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create92cf4b641ae77b3def4d4581fcf47044.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\PersonaController::create
* @see app/Http/Controllers/PersonaController.php:10
* @route '/personas'
*/
create92cf4b641ae77b3def4d4581fcf47044.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create92cf4b641ae77b3def4d4581fcf47044.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\PersonaController::create
* @see app/Http/Controllers/PersonaController.php:10
* @route '/personas'
*/
const create92cf4b641ae77b3def4d4581fcf47044Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create92cf4b641ae77b3def4d4581fcf47044.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\PersonaController::create
* @see app/Http/Controllers/PersonaController.php:10
* @route '/personas'
*/
create92cf4b641ae77b3def4d4581fcf47044Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create92cf4b641ae77b3def4d4581fcf47044.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\PersonaController::create
* @see app/Http/Controllers/PersonaController.php:10
* @route '/personas'
*/
create92cf4b641ae77b3def4d4581fcf47044Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create92cf4b641ae77b3def4d4581fcf47044.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

create92cf4b641ae77b3def4d4581fcf47044.form = create92cf4b641ae77b3def4d4581fcf47044Form
/**
* @see \App\Http\Controllers\PersonaController::create
* @see app/Http/Controllers/PersonaController.php:10
* @route '/personas/crear'
*/
const createe06a3d1c0ed0d9994fc9eea50bfeac9b = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: createe06a3d1c0ed0d9994fc9eea50bfeac9b.url(options),
    method: 'get',
})

createe06a3d1c0ed0d9994fc9eea50bfeac9b.definition = {
    methods: ["get","head"],
    url: '/personas/crear',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\PersonaController::create
* @see app/Http/Controllers/PersonaController.php:10
* @route '/personas/crear'
*/
createe06a3d1c0ed0d9994fc9eea50bfeac9b.url = (options?: RouteQueryOptions) => {
    return createe06a3d1c0ed0d9994fc9eea50bfeac9b.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\PersonaController::create
* @see app/Http/Controllers/PersonaController.php:10
* @route '/personas/crear'
*/
createe06a3d1c0ed0d9994fc9eea50bfeac9b.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: createe06a3d1c0ed0d9994fc9eea50bfeac9b.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\PersonaController::create
* @see app/Http/Controllers/PersonaController.php:10
* @route '/personas/crear'
*/
createe06a3d1c0ed0d9994fc9eea50bfeac9b.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: createe06a3d1c0ed0d9994fc9eea50bfeac9b.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\PersonaController::create
* @see app/Http/Controllers/PersonaController.php:10
* @route '/personas/crear'
*/
const createe06a3d1c0ed0d9994fc9eea50bfeac9bForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: createe06a3d1c0ed0d9994fc9eea50bfeac9b.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\PersonaController::create
* @see app/Http/Controllers/PersonaController.php:10
* @route '/personas/crear'
*/
createe06a3d1c0ed0d9994fc9eea50bfeac9bForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: createe06a3d1c0ed0d9994fc9eea50bfeac9b.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\PersonaController::create
* @see app/Http/Controllers/PersonaController.php:10
* @route '/personas/crear'
*/
createe06a3d1c0ed0d9994fc9eea50bfeac9bForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: createe06a3d1c0ed0d9994fc9eea50bfeac9b.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

createe06a3d1c0ed0d9994fc9eea50bfeac9b.form = createe06a3d1c0ed0d9994fc9eea50bfeac9bForm

/**
* Multiple routes resolve to \App\Http\Controllers\PersonaController::create, so this export is a
* dictionary keyed by URI rather than a callable. Call a specific route with `create['<uri>'](...)`,
* or import the route by name from your generated `routes/` directory.
*/
export const create = {
    '/personas': create92cf4b641ae77b3def4d4581fcf47044,
    '/personas/crear': createe06a3d1c0ed0d9994fc9eea50bfeac9b,
}

/**
* @see \App\Http\Controllers\PersonaController::store
* @see app/Http/Controllers/PersonaController.php:15
* @route '/personas'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/personas',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\PersonaController::store
* @see app/Http/Controllers/PersonaController.php:15
* @route '/personas'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\PersonaController::store
* @see app/Http/Controllers/PersonaController.php:15
* @route '/personas'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\PersonaController::store
* @see app/Http/Controllers/PersonaController.php:15
* @route '/personas'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\PersonaController::store
* @see app/Http/Controllers/PersonaController.php:15
* @route '/personas'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

const PersonaController = { create, store }

export default PersonaController