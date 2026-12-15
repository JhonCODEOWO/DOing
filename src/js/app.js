import { Menu } from "./menu";
import { Modal } from "./modal";
import { required, Validator } from "./validator";

export function app(){
    window.App = {};
    window.App.Menu = Menu;
    window.App.Modal = Modal;
    window.App.Validator = Validator;
    window.App.Validations = {};
    window.App.Validations.required = required;
}