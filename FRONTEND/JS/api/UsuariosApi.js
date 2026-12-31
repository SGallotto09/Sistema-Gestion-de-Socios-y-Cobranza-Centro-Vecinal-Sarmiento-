import { pedir } from "./pedir.js";

export class UserApi {
    getUsuarios(rol) {
        return pedir(`UserController.php?rol=${encodeURIComponent(rol)}`);
    }
}
