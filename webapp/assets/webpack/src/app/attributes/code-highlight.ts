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
@customAttribute('code-highlight')
export class CodeHighlight
{
    @bindable({primary:true}) public language: string;

    private copyButton : HTMLButtonElement;
    private code: string;
    public constructor(
        private readonly logger: ILogger = resolve(ILogger).scopeTo('CodeHighlight'),
        private readonly platform: IPlatform = resolve(IPlatform),
        private readonly element: HTMLElement = resolve(INode) as HTMLElement
    )
    {
        this.logger.trace('constructor');

    }
    public attaching()
    {
        this.logger.trace('Attaching');
        const codeElement = this.element.querySelector('code');
        const copyButton = this.element.querySelector('button');
        if(copyButton) {
            this.copyButton = copyButton as HTMLButtonElement;
            copyButton.addEventListener('click', this.onClickCopy);
        }
        const codeData = codeElement?.textContent;
        if (codeData) {
            if (codeData && this.copyButton) {
                this.code = codeData.trim();
            }
            if (this.language !== '' && Prism.languages[this.language]) {
                this.logger.trace('Language found', this.language);
                const code = Prism.highlight(codeData.trim(), Prism.languages[this.language], this.language);
                codeElement.innerHTML = "\n" + code;
            }

        }
    }

    public attached()
    {
        this.logger.trace('Attached');
    }

    public detaching()
    {
        if (this.copyButton) {
            this.copyButton.removeEventListener('click', this.onClickCopy);
        }
        this.logger.trace('Detaching');
    }
    public detached()
    {
        this.logger.trace('Detached');
    }

    private onClickCopy = (e: Event) => {
        e.preventDefault();

            if (this.code) {
                this.platform.window.navigator.clipboard.writeText(this.code.trim())
                    .then(() => {
                    if (this.copyButton) {
                        const originalHtml = this.copyButton.innerHTML;
                        this.copyButton.innerHTML = '<svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">\n' +
                            '  <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" />\n' +
                            '</svg>';
                        setTimeout(() => {
                            if (this.copyButton) {
                                this.copyButton.innerHTML = originalHtml;
                            }
                        }, 2000);
                    }
                }).catch(err => {
                    this.logger.error('Failed to copy text: ', err);
                });
            }
    }
}