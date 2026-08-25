import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\PersonaController::index
* @see app/Http/Controllers/PersonaController.php:9
* @route '/personas'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/personas',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\PersonaController::index
* @see app/Http/Controllers/PersonaController.php:9
* @route '/personas'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\PersonaController::index
* @see app/Http/Controllers/PersonaController.php:9
* @route '/personas'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\PersonaController::index
* @see app/Http/Controllers/PersonaController.php:9
* @route '/personas'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\PersonaController::index
* @see app/Http/Controllers/PersonaController.php:9
* @route '/personas'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\PersonaController::index
* @see app/Http/Controllers/PersonaController.php:9
* @route '/personas'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\PersonaController::index
* @see app/Http/Controllers/PersonaController.php:9
* @route '/personas'
*/
indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

index.form = indexForm

/**
* @see \App\Http\Controllers\PersonaController::crear
* @see app/Http/Controllers/PersonaController.php:9
* @route '/personas/crear'
*/
export const crear = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: crear.url(options),
    method: 'get',
})

crear.definition = {
    methods: ["get","head"],
    url: '/personas/crear',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\PersonaController::crear
* @see app/Http/Controllers/PersonaController.php:9
* @route '/personas/crear'
*/
crear.url = (options?: RouteQueryOptions) => {
    return crear.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\PersonaController::crear
* @see app/Http/Controllers/PersonaController.php:9
* @route '/personas/crear'
*/
crear.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: crear.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\PersonaController::crear
* @see app/Http/Controllers/PersonaController.php:9
* @route '/personas/crear'
*/
crear.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: crear.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\PersonaController::crear
* @see app/Http/Controllers/PersonaController.php:9
* @route '/personas/crear'
*/
const crearForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: crear.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\PersonaController::crear
* @see app/Http/Controllers/PersonaController.php:9
* @route '/personas/crear'
*/
crearForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: crear.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\PersonaController::crear
* @see app/Http/Controllers/PersonaController.php:9
* @route '/personas/crear'
*/
crearForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: crear.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

crear.form = crearForm

/**
* @see \App\Http\Controllers\PersonaController::guardar
* @see app/Http/Controllers/PersonaController.php:14
* @route '/personas'
*/
export const guardar = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: guardar.url(options),
    method: 'post',
})

guardar.definition = {
    methods: ["post"],
    url: '/personas',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\PersonaController::guardar
* @see app/Http/Controllers/PersonaController.php:14
* @route '/personas'
*/
guardar.url = (options?: RouteQueryOptions) => {
    return guardar.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\PersonaController::guardar
* @see app/Http/Controllers/PersonaController.php:14
* @route '/personas'
*/
guardar.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: guardar.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\PersonaController::guardar
* @see app/Http/Controllers/PersonaController.php:14
* @route '/personas'
*/
const guardarForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: guardar.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\PersonaController::guardar
* @see app/Http/Controllers/PersonaController.php:14
* @route '/personas'
*/
guardarForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: guardar.url(options),
    method: 'post',
})

guardar.form = guardarForm

const personas = {
    index: Object.assign(index, index),
    crear: Object.assign(crear, crear),
    guardar: Object.assign(guardar, guardar),
}

export default personas