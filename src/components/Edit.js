import { TextControl } from '@wordpress/components'
import { useBlockProps } from '@wordpress/block-editor'

export default function Edit({ attributes, setAttributes }) {

    const customProps = {};

    const blockProps = useBlockProps(customProps);

    return <>
        <div {...blockProps}>
            <TextControl value={attributes.hello_text || ''} onChange={(value) => {
                setAttributes({ hello_text: value });
            }} />
        </div>
    </>
}