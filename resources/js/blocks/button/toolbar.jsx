import { ToolbarGroup, ToolbarButton, Popover } from '@wordpress/components';
import { BlockControls } from '@wordpress/block-editor';
import { useState, useRef } from '@wordpress/element';
import { __experimentalLinkControl as LinkControl } from '@wordpress/block-editor';

const ButtonToolbar = ({ attributes, setAttributes }) => {
  const [isLinkPickerVisible, setIsLinkPickerVisible] = useState(false);
  const buttonRef = useRef(null);

  const onChangeLink = (newLink) => {
    setAttributes({
      link: {
        ...attributes.link,
        href: newLink.url,
        target: newLink.opensInNewTab ? '_blank' : '',
        rel: newLink.opensInNewTab ? 'noopener noreferrer' : ''
      }
    });
    setIsLinkPickerVisible(false);
  };

  return (
    <>
      <BlockControls>
        <ToolbarGroup>
          <ToolbarButton
            ref={buttonRef}
            icon="admin-links"
            label="Insert Link"
            onClick={() => setIsLinkPickerVisible((prev) => !prev)}
            isPressed={isLinkPickerVisible}
          />
        </ToolbarGroup>
      </BlockControls>

      {isLinkPickerVisible && (
        <Popover
          anchorRef={buttonRef.current}
          position="bottom center"
          onClose={() => setIsLinkPickerVisible(false)}
        >
          <LinkControl
            searchInputPlaceholder="Search or type URL"
            value={{
              url: attributes.link?.href || '',
              opensInNewTab: attributes.link?.target === '_blank'
            }}
            onChange={onChangeLink}
            settings={[
              {
                id: 'opensInNewTab',
                title: 'Open in new tab',
                onChange: (isChecked) => setAttributes({
                  link: {
                    ...attributes.link,
                    target: isChecked ? '_blank' : '',
                    rel: isChecked ? 'noopener noreferrer' : ''
                  }
                }),
                checked: attributes.link?.target === '_blank'
              }
            ]}
          />
        </Popover>
      )}
    </>
  );
};

export default ButtonToolbar; 