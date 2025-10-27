const PluggedInModules = {}

try {
    PluggedInModules['user'] = {path: require('@devModules/user'), enabled: true} // special user Module ()
} catch (e) {
    // console.error('no User Module', e)
}

try {
    PluggedInModules['roles_permissions'] = {path: require('@devModules/rolespermissions'), enabled: true} // special user Module ()
} catch (e) {
    // console.error('no User Module', e)
}

try {
    PluggedInModules['gallery'] = {path: require('@devModules/gallery'), enabled: true} // special user Module ()
} catch (e) {
    // console.error('no User Module', e)
}

try {
    PluggedInModules['factory'] = {path: require('@devModules/factory'), enabled: true} // special user Module ()
} catch (e) {
    // console.error('no User Module', e)
}

export default PluggedInModules
