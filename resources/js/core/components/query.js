/**
 * Elements matching selector inside root, including root itself.
 *
 * @param {ParentNode|Element|Document} root
 * @param {string} selector
 * @returns {Element[]}
 */
export function queryWithin(root, selector) {
    const scope = root && typeof root.querySelectorAll === 'function' ? root : document;
    const nodes = Array.from(scope.querySelectorAll(selector));

    if (typeof scope.matches === 'function' && scope.matches(selector)) {
        nodes.unshift(scope);
    }

    return nodes;
}
