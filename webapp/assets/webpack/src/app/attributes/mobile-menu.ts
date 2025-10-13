import {IEventAggregator, ILogger, IPlatform, bindable, IDisposable, customAttribute, INode, resolve} from 'aurelia';
import Prism from 'prismjs';
import 'prismjs/components/prism-markup-templating';
import 'prismjs/components/prism-php';
import 'prismjs/components/prism-php-extras';
import 'prismjs/components/prism-sql';
import 'prismjs/components/prism-bash';
import 'prismjs/components/prism-json';
import 'prismjs/components/prism-typescript';
import 'prismjs/components/prism-scss';
import 'prismjs/components/prism-js-extras';
import 'prismjs/components/prism-graphql';
@customAttribute('mobile-menu')
export class MobileMenu
{

    private hamburgerButton: HTMLElement;
    private mobilePanel: HTMLElement;
    private closeIcon: HTMLElement;
    private openIcon: HTMLElement;
    private isOpen = false;
    public constructor(
        private readonly logger: ILogger = resolve(ILogger).scopeTo('MobileMenu'),
        private readonly platform: IPlatform = resolve(IPlatform),
        private readonly element: HTMLElement = resolve(INode) as HTMLElement
    )
    {
        this.logger.trace('constructor');

    }
    public attaching()
    {
        this.logger.trace('Attaching');
        this.hamburgerButton = this.element.querySelector('[data-menu=hamburger]') as HTMLButtonElement;
        this.mobilePanel = this.element.querySelector('[data-menu=panel]') as HTMLDivElement;
        this.closeIcon = this.element.querySelector('[data-menu=close-icon]') as HTMLElement;
        this.openIcon = this.element.querySelector('[data-menu=open-icon]') as HTMLElement;
    }

    public attached()
    {
        this.logger.trace('Attached');
        this.togglePanel();
        this.hamburgerButton?.addEventListener('click', this.onClickHamburger);
    }

    public detaching()
    {
        this.logger.trace('Detaching');
        this.hamburgerButton?.removeEventListener('click', this.onClickHamburger);
    }
    public detached()
    {
        this.logger.trace('Detached');
    }

    private onClickHamburger = (e: Event) => {
        e.preventDefault();
        this.isOpen = !this.isOpen;
        this.togglePanel();
        this.logger.trace('onClickHamburger', this.isOpen);
    }

    private togglePanel()
    {
        if (this.isOpen) {
            this.mobilePanel?.classList.remove('hidden');
            this.closeIcon?.classList.remove('hidden');
            this.openIcon?.classList.add('hidden');
        } else {
            this.mobilePanel?.classList.add('hidden');
            this.closeIcon?.classList.add('hidden');
            this.openIcon?.classList.remove('hidden');
        }
    }
}