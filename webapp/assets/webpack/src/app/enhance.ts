import {IEventAggregator, ILogger, INode, resolve} from 'aurelia';

export class Enhance {
    constructor(
        private readonly logger: ILogger = resolve(ILogger).scopeTo('Enhance'),
        private readonly ea: IEventAggregator = resolve(IEventAggregator),
        private readonly element: HTMLElement = resolve(INode) as HTMLElement,
    ) {
        this.logger.debug('constructor');
    }

    public attaching()
    {
        this.logger.debug('Attaching');
    }
}