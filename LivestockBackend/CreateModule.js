const fs = require('fs')
const path = require('path')
const fsExtra = require('fs-extra')
var mysql = require('mysql');

const args = process.argv.slice(2)
const params = {}
for (let i = 0; i < args.length; i++) {
    const arg = args[i]
    if (arg.startsWith('--')) {
        const [key, value] = arg.slice(2).split('=')
        params[key] = value
    }
}

const oldNameSpace = `\\TemplateModule\\`
const nameSpace = `\\${params.nameSpace ?? params.newModuleName}\\`
const oldName = "TemplateModule"
const newName = params.newModuleName
const tableName = params.table
const newFolderPath = `app/Modules/${nameSpace}`
let columns = ['key']

const getColumnsOfTable = (tableName) => {
    return new Promise((resolve, reject) => {
        var connection = mysql.createConnection({
            host: '127.0.0.1',
            user: 'root',
            password: "",
            port: "3306",
            database: 'animals_db'
        });

        if (tableName) {
            connection.connect(function (err) {
                if (err) reject(err);
                connection.query(`SHOW COLUMNS FROM ${tableName}`, function (err, result) {
                    if (err) reject(err);
                    resolve(result);
                });
            });
        }
    });
}

const types = (type) => {
    if (type.indexOf('int') > -1) {
        return 'integer'
    }
    if (type.indexOf('varchar') > -1 || type.indexOf('time') > -1 || type.indexOf('date') > -1 || type.indexOf('enum') > -1) {
        return 'string'
    }
    if (type.indexOf('double') > -1 || type.indexOf('float') > -1 || type.indexOf('decimal') > -1) {
        return 'float'
    }
}

const oldDtoAttrs = "public $key;"

const newDtoAttrs = (key, type) => {
    return `/** @var ${types(type)} $${key} */
    public $${key};\n\n\n`
}

const oldRequestRules = "            'key' => ['required']"

const newRequestRules = (key, type) => {
    return `            '${key}' => ['required', '${types(type)}'],\n`
}

async function replaceInFile(filePath, oldText, newText, columns) {
    let data = fs.readFileSync(filePath, 'utf8')
    data = data.replaceAll(oldNameSpace, nameSpace)
    data = data.replace(new RegExp(oldText, 'g'), newText)

    if (filePath.endsWith("StoreTemplateModuleDTO.php")) {
        let StoreDtoAttrs = ""
        let StoreDtoData = ""
        columns.forEach(column => {
            StoreDtoAttrs += newDtoAttrs(column.Field, column.Type)
            StoreDtoData += `            "${column.Field}" => $request["${column.Field}"],\n`
        })
        data = data.replace(oldDtoAttrs, StoreDtoAttrs)
        data = data.replace(`            'key' => $request['key']`, StoreDtoData)
    }

    if (filePath.endsWith("UpdateTemplateModuleDTO.php")) {
        let UpdateDtoAttrs = ""
        let UpdateDtoData = ""
        columns.forEach(column => {
            UpdateDtoAttrs += newDtoAttrs(column.Field, column.Type)
            UpdateDtoData += `            "${column.Field}" => isset($request["${column.Field}"]) ? $request["${column.Field}"] : $${newName}->${column.Field},\n`
        })
        data = data.replace(oldDtoAttrs, UpdateDtoAttrs)
        data = data.replace(`            'key' => isset($request['key'])`, UpdateDtoData)
    }

    if (filePath.endsWith("StoreTemplateModuleRequest.php")) {
        let StoreResuestRules = ""
        columns.forEach(column => {
            StoreResuestRules += newRequestRules(column.Field, column.Type)
        })
        data = data.replace(oldRequestRules, StoreResuestRules)
    }

    if (filePath.endsWith("TemplateModule.php")) {
        let ModelData = ""
        columns.forEach(column => {
            ModelData += `        "${column.Field}",\n`
        })
        data = data.replace(`        'key',`, ModelData)
    }

    fs.writeFileSync(filePath, data, 'utf8')
}

const copyFolder = () => {
    const sourceDir = path.join(__dirname, "app/Modules/TemplateModule")
    const destinationDir = path.join(__dirname, `app/Modules/${nameSpace}`)
    try {
        fsExtra.copySync(sourceDir, destinationDir)
        // console.log(`Copied directory from ${sourceDir} to ${destinationDir}`)
    } catch (err) {
        console.error(err)
    }
}

async function renameFilesAndFolders(dir) {
    const files = fs.readdirSync(dir)
    for (const file of files) {
        const filePath = path.join(dir, file)
        const newFilePath = path.join(dir, file.replace(oldName, newName))
        // console.log(filePath, '-----', newFilePath)

        if (fs.lstatSync(filePath).isDirectory()) {
            await renameFilesAndFolders(filePath, oldName, newName)
            fs.renameSync(filePath, newFilePath)
        } else {
            await replaceInFile(filePath, oldName, newName, columns)
            fs.renameSync(filePath, newFilePath)
        }
    }
}

// Usage
async function boot() {
    if (tableName) {
        columns = await getColumnsOfTable(tableName);
        columns = columns.filter(x => x.Field !== 'id' && x.Field !== 'created_at' && x.Field !== 'updated_at' && x.Field !== 'deleted_at')
    }
    copyFolder()
    await renameFilesAndFolders(path.join(__dirname, newFolderPath))
    process.exit()
}

boot()

