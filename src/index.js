/**
 * Wordpress denpedencies
 */
const { registerBlockType } = wp.blocks;

/**
 * Internal dependencies
 */
import Edit from "./components/Edit";
import './index.scss'



registerBlockType('experiments-admin/hello-store', {

    title: 'Hello Store',
    icon: 'smiley',
    category: 'text',
    attributes: {
        hello_text: {
            type: 'string',
            default: ''
        }
    },
    edit: Edit,
    save: (props) => null
})
