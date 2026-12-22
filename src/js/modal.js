export class Modal {
    buttonTrigger = null;
    parent = null;
    modal = null;
    opened = false;
    closeIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 1024 1024">
	<path d="M0 0h1024v1024H0z" fill="none" />
	<path fill="currentColor" fill-rule="evenodd" d="M799.855 166.312c.023.007.043.018.084.059l57.69 57.69c.041.041.052.06.059.084a.1.1 0 0 1 0 .069c-.007.023-.018.042-.059.083L569.926 512l287.703 287.703c.041.04.052.06.059.083a.12.12 0 0 1 0 .07c-.007.022-.018.042-.059.083l-57.69 57.69c-.041.041-.06.052-.084.059a.1.1 0 0 1-.069 0c-.023-.007-.042-.018-.083-.059L512 569.926L224.297 857.629c-.04.041-.06.052-.083.059a.12.12 0 0 1-.07 0c-.022-.007-.042-.018-.083-.059l-57.69-57.69c-.041-.041-.052-.06-.059-.084a.1.1 0 0 1 0-.069c.007-.023.018-.042.059-.083L454.073 512L166.371 224.297c-.041-.04-.052-.06-.059-.083a.12.12 0 0 1 0-.07c.007-.022.018-.042.059-.083l57.69-57.69c.041-.041.06-.052.084-.059a.1.1 0 0 1 .069 0c.023.007.042.018.083.059L512 454.073l287.703-287.702c.04-.041.06-.052.083-.059a.12.12 0 0 1 .07 0Z" />
</svg>
`

    /**
     * Animation classnames needed in modal to show animations.
     */
    animationClassNames = {
        none: 'modalParent__Modal_Closed',
        block: 'modalParent__Modal_Opened',
    };
    /**
     * API Constructor
     * @param elements A object with button and modal elements {button, modal}
     * @returns {any}
     */
    constructor(elements) {
        const {button, modal} = elements;
        this.buttonTrigger = document.querySelector(button);
        this.modal = document.querySelector(modal);

        if(this.buttonTrigger == null || this.modal == null) throw new Error(`Can't initialize modal API since ${button} or ${modal} doesn't exists in DOM, remember you should pass querySelector strings.`);

        this.initializeComponents();

        this.buttonTrigger.onclick = (e) => {
            e.stopPropagation();
            this.execChangeModal();
        }
    }

    initializeComponents() {
        const body = document.querySelector('body');
        this.modal.classList.add('modalParent__Modal');
        this.modal.onclick = e => {
            e.stopPropagation();
        }

        /**
         * Sets a handler for every transitionend in modal element.
         */
        this.modal.ontransitionend = (e) => {
            if(e.target !== this.modal) return;
            if(!this.getOpenedState()) this.parent.style.display = 'none';
        }

        //Setting up close button...
        const closeBtn = document.createElement('button');
        closeBtn.classList.add('modalParent__closeBtn');
        closeBtn.onclick = (e) => {
            e.stopPropagation();
            this.execChangeModal();
        }
        closeBtn.innerHTML = this.closeIcon;

        //Setting up parent element...
        const parent = document.createElement('div');
        this.parent = parent;
        this.parent.style.display = 'none';
        this.parent.onclick = (e) => {
            e.stopPropagation();
            this.execChangeModal();
        }
        this.parent.classList.add('modalParent');

        //Appending every element in parent
        this.parent.appendChild(closeBtn);
        this.parent.appendChild(this.modal);

        //Appending modal parent outside body
        body.after(parent);
    }

    /**
     * Change state value of opened property.
     * @returns {void}
     */
    changeOpenedState() {
        this.opened = !this.opened;
    }

    /**
     *  Get actual state of opened property
     * @returns {any}
     */
    getOpenedState(){
        return this.opened;
    }

    /**
     * Close programmatically the current modal.
     * @returns {void}
     */
    close(){
        if(!this.getOpenedState()) return;

        this.deleteAnimationClass('block')

        this.opened = false;
        this.changeModalView('none');
    }

    /**
     * Changes display style property to state argument value. It only admits `none` and `block` values.
     * @param {string} state The state that modal property class will be changed.
     * @returns {void}
     */
    changeModalView(state){
        const supportedDisplayStates = ['none', 'block']
        if(!supportedDisplayStates.includes(state)) return;
        if(state === 'none') {
            this.addModalStateAnimationClass(state);
            return;
        }

        setTimeout(() => this.addModalStateAnimationClass(state), 10);
        this.parent.style.display = state;
    }

    addModalStateAnimationClass(state){
        if(this.modal === null) return;
        const className = this.animationClassNames[state];

        this.modal.classList.add(className);
    }

    deleteAnimationClass(state){
        const classNameToDelete = this.animationClassNames[state];
        if(this.modal === null) return;
        this.modal.classList.remove(classNameToDelete);
    }

    /**
     * Execs a change in `opened` property and reflects the results in DOM based on actual state.
     * @returns {void}
     */
    execChangeModal(){
        let displayToApply = null;
        
        (this.getOpenedState())
                ? displayToApply = 'block'
                : displayToApply = 'none';
        this.deleteAnimationClass(displayToApply);
        
        this.changeOpenedState();
        
        (this.getOpenedState())
                ? displayToApply = 'block'
                : displayToApply = 'none';
        this.changeModalView(displayToApply);
    }
}