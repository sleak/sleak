import { createDslComponent } from './createDslComponent';

const dslRegistry = {};

export const Alert = createDslComponent('alert', {}, dslRegistry);
dslRegistry.alert = Alert;

export const Button = createDslComponent('button', {}, dslRegistry);
dslRegistry.button = Button;

export const Badge = createDslComponent('badge', {}, dslRegistry);
dslRegistry.badge = Badge;

export const Icon = createDslComponent('icon', {}, dslRegistry);
dslRegistry.icon = Icon;

export const Section = createDslComponent('section', {}, dslRegistry);
dslRegistry.section = Section;

export const Container = createDslComponent('container', {}, dslRegistry);
dslRegistry.container = Container;

export const Grid = createDslComponent('grid', {}, dslRegistry);
dslRegistry.grid = Grid;

export const GridColumn = createDslComponent('grid-column', {}, dslRegistry);
dslRegistry['grid-column'] = GridColumn;

export const HalfContainer = createDslComponent('half-container', {}, dslRegistry);
dslRegistry['half-container'] = HalfContainer;

export const PlainCard = createDslComponent('plain-card', {}, dslRegistry);
dslRegistry['plain-card'] = PlainCard;

export { dslRegistry };
