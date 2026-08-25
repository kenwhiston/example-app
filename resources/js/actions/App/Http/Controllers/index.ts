import ArticuloController from './ArticuloController'
import PersonaController from './PersonaController'
import Settings from './Settings'

const Controllers = {
    ArticuloController: Object.assign(ArticuloController, ArticuloController),
    PersonaController: Object.assign(PersonaController, PersonaController),
    Settings: Object.assign(Settings, Settings),
}

export default Controllers