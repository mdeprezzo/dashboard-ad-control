<template>
  <ComponentCard>
    <template #header>
      <div class="bb-base-text-editor-toolbar space-x-2">
        <button
          v-if="!hide.includes('bold')"
          :class="{ 'is-active': editor?.isActive('bold') }"
          @click="setInlineStyle('bold')"
          class="bb-base-text-editor-btn"
          type="button"
          aria-label="Barrato"
          :disabled="disabled || readonly"
          title="Grassetto"
        >
          <BoldIcon />
        </button>
        <button
          v-if="!hide.includes('italic')"
          :class="{ 'is-active': editor?.isActive('italic') }"
          @click="setInlineStyle('italic')"
          class="bb-base-text-editor-btn"
          type="button"
          aria-label="Corsivo"
          :disabled="disabled || readonly"
          title="Corsivo"
        >
          <ItalicIcon />
        </button>
        <button
          v-if="!hide.includes('underline')"
          :class="{ 'is-active': editor?.isActive('underline') }"
          @click="setInlineStyle('underline')"
          class="bb-base-text-editor-btn"
          type="button"
          aria-label="Sottolineato"
          :disabled="disabled || readonly"
          title="Sottolineato"
        >
          <UnderlineIcon />
        </button>
        <button
          v-if="!hide.includes('strike')"
          :class="{ 'is-active': editor?.isActive('strike') }"
          @click="setInlineStyle('strike')"
          class="bb-base-text-editor-btn"
          type="button"
          aria-label="Barrato"
          :disabled="disabled || readonly"
          title="Barrato"
        >
          <StrikeIcon />
        </button>
        <button
          v-if="!hide.includes('highlight')"
          :class="{ 'is-active': editor?.isActive('highlight') }"
          @click="setInlineStyle('highlight')"
          class="bb-base-text-editor-btn"
          type="button"
          aria-label="Evidenzia"
          :disabled="disabled || readonly"
          title="Evidenzia"
        >
          <HighlighterIcon />
        </button>
        <button
          v-if="!hide.includes('link')"
          :class="{ 'is-active': editor?.isActive('link') }"
          class="bb-base-text-editor-btn"
          @click="setLink"
          type="button"
          aria-label="Url"
          :disabled="disabled || readonly"
          title="Url"
        >
          <LinkIcon />
        </button>        
        <button
          v-if="!hide.includes('code')"
          :class="{ 'is-active': editor?.isActive('code') }"
          @click="setInlineStyle('code')"
          class="bb-base-text-editor-btn"
          type="button"
          aria-label="Codice in linea"
          :disabled="disabled || readonly"
          title="Codice in linea"
        >
          <CodeIcon />
        </button>
        <button
          v-if="!hide.includes('remove_format')"
          @click="editor?.chain().focus().unsetAllMarks().run()"
          class="bb-base-text-editor-btn"
          type="button"
          aria-label="Rimuovi formattazione"
          :disabled="disabled || readonly"
          title="Rimuovi formattazione"
        >
          <EraserIcon />
        </button>
        <button
          v-if="!hide.includes('p')"
          :class="{ 'is-active': editor?.isActive('paragraph') }"
          @click="setBlockStyle('p')"
          class="bb-base-text-editor-btn"
          type="button"
          aria-label="Paragrafo"
          :disabled="disabled || readonly"
          title="Paragrafo"
        >
          <ParagraphIcon />
        </button>

        <button
          v-if="!hide.includes('ul')"
          @click="setBlockStyle('ul')"
          :class="{ 'is-active': editor?.isActive('bulletList') }"
          class="bb-base-text-editor-btn"
          type="button"
          aria-label="Elenco puntato"
          :disabled="disabled || readonly"
          title="Elenco puntato"
        >
          <UnorderedListIcon />
        </button>
        <button
          v-if="!hide.includes('ol')"
          @click="setBlockStyle('ol')"
          :class="{ 'is-active': editor?.isActive('orderedList') }"
          class="bb-base-text-editor-btn"
          type="button"
          aria-label="Elenco ordinato"
          :disabled="disabled || readonly"
          title="Elenco ordinato"
        >
          <OrderedListIcon />
        </button>
        <button
          v-if="!hide.includes('code')"
          @click="setBlockStyle('code')"
          :class="{ 'is-active': editor?.isActive('codeBlock') }"
          class="bb-base-text-editor-btn"
          type="button"
          aria-label="Blocco di codice"
          :disabled="disabled || readonly"
          title="Blocco di codice"
        >
          <CodeSquareIcon />
        </button>
        <button
          v-if="!hide.includes('quote')"
          @click="setBlockStyle('quote')"
          :class="{ 'is-active': editor?.isActive('blockquote') }"
          class="bb-base-text-editor-btn"
          type="button"
          aria-label="Citazione"
          :disabled="disabled || readonly"
          title="Citazione"
        >
          <QuoteIcon />
        </button>
        <button
          v-if="!hide.includes('hr')"
          @click="addNewElement('hr')"
          :class="{ 'is-active': editor?.isActive('hr') }"
          class="bb-base-text-editor-btn"
          type="button"
          aria-label="Rottura tematica / Regola orizzontale"
          :disabled="disabled || readonly"
          title="Rottura tematica / Regola orizzontale"
        >
          <HorizontalRuleIcon />
        </button>
        <button
          v-if="!hide.includes('br')"
          @click="addNewElement('br')"
          :class="{ 'is-active': editor?.isActive('br') }"
          class="bb-base-text-editor-btn"
          type="button"
          aria-label="Vai a capo"
          :disabled="disabled || readonly"
          title="Vai a capo"
        >
          <TextWrapIcon />
        </button>
        <button
          v-if="!hide.includes('undo')"
          @click="commitAction('undo')"
          class="bb-base-text-editor-btn"
          type="button"
          aria-label="Annulla"
          :disabled="disabled || readonly"
          title="Annulla"
        >
          <UndoIcon />
        </button>
        <button
          v-if="!hide.includes('redo')"
          @click="commitAction('redo')"
          class="bb-base-text-editor-btn"
          type="button"
          aria-label="Rifai"
          :disabled="disabled || readonly"
          title="Rifai"
        >
          <RedoIcon />
        </button>
      </div>
    </template>

    <div class="bb-base-text-editor-content">
      <editor-content :editor="editor" />
    </div>  
  </ComponentCard>
</template>

<script setup lang="ts">
import { ref, onBeforeUnmount, watch, computed } from 'vue'
import { useEditor, EditorContent } from '@tiptap/vue-3'
import { debounce } from 'lodash'
import {
  PictureIcon,
  UnorderedListIcon,
  OrderedListIcon,
  UnderlineIcon,
  BoldIcon,
  ItalicIcon,
  StrikeIcon,
  HighlighterIcon,
  CodeIcon,
  EraserIcon,
  ParagraphIcon,
  CodeSquareIcon,
  QuoteIcon,
  HorizontalRuleIcon,
  TextWrapIcon,
  UndoIcon,
  RedoIcon,
  LinkIcon,
} from "../../../icons";

import Highlight from '@tiptap/extension-highlight'
import Image from '@tiptap/extension-image'
import StarterKit from '@tiptap/starter-kit'
import Underline from '@tiptap/extension-underline'
import Mention from '@tiptap/extension-mention'
import Bold from '@tiptap/extension-bold'
import Link from '@tiptap/extension-link'

import ComponentCard from '@/components/common/ComponentCard.vue'

type InlineStyle =
  | 'bold'
  | 'italic'
  | 'underline'
  | 'strike'
  | 'code'
  | 'highlight'

type BlockStyle =
  | 'p'
  | 'h1'
  | 'h2'
  | 'h3'
  | 'h4'
  | 'h5'
  | 'h6'
  | 'code'
  | 'quote'
  | 'ul'
  | 'ol'

type Props = {
  disabled?: boolean
  hasErrors?: boolean
  hide?: (
    | InlineStyle
    | BlockStyle
    | Element
    | 'remove_format'
    | 'clear'
    | 'undo'
    | 'redo'
    | 'link'
  )[]
  id?: string
  modelValue?: string | null
  placeholder?: string
  readonly?: boolean
  suggestion?: any
}

const props = withDefaults(defineProps<Props>(), {
  modelValue: null,
  hide: () => []
})

const emit = defineEmits<{
  (e: 'update:modelValue', content: string): void
  (e: 'blur', content: FocusEvent): void
  (e: 'focus', content: FocusEvent): void
}>()

const lastValue = ref(props.modelValue)
const debouncedLastValue = ref(props.modelValue)

const CustomBold = Bold.extend({
  addAttributes() {
    return {
      draggable: true,
      color: {
        default: null
      },
      class: {
        default: null,
        renderHTML: attributes => {
          // … and return an object with HTML attributes.
          return {
            class: `${attributes.class}`
          }
        }
      }
    }
  }
})

const editor = useEditor({
  content: props.modelValue,
  extensions: [
    StarterKit,
    Underline,
    Highlight,
    Image,
    Link.configure({
      openOnClick: false, // opzionale
      autolink: true,
      linkOnPaste: true,
      HTMLAttributes: {
        target: '_blank',
        rel: 'noopener noreferrer',
      },
    }),    
    Mention.configure({
      HTMLAttributes: {
        class: 'mention'
      },
      suggestion: props.suggestion
    }),
    CustomBold
  ],
  editable: !(props.disabled || props.readonly),
  onUpdate: ({ editor }) => {
    const value = editor.getHTML()
    lastValue.value = value
    updateDebouncedLastValue(value)
    emit('update:modelValue', value)
  },
  onBlur: ({ event }) => emit('blur', event),
  onFocus: ({ event }) => emit('focus', event)
})

onBeforeUnmount(() => {
  if (editor.value) {
    editor.value.destroy()
  }
})

const updateDebouncedLastValue = debounce((value: string) => {
  debouncedLastValue.value = value
}, 500)

/**
 * Styles that are applied to the entire tag they are applied to.
 * A <p> that is applied a H1 style will become entirely an H1
 */
 const setBlockStyle = (style: BlockStyle) => {
  if (editor.value) {
    switch (style) {
      case 'p':
        editor.value.chain().focus().setParagraph().run()
        break
      case 'h1':
        editor.value.chain().focus().setHeading({ level: 1 }).run()
        break
      case 'h2':
        editor.value.chain().focus().setHeading({ level: 2 }).run()
        break
      case 'h3':
        editor.value.chain().focus().setHeading({ level: 3 }).run()
        break
      case 'h4':
        editor.value.chain().focus().setHeading({ level: 4 }).run()
        break
      case 'h5':
        editor.value.chain().focus().setHeading({ level: 5 }).run()
        break
      case 'h6':
        editor.value.chain().focus().setHeading({ level: 6 }).run()
        break
      case 'code':
        editor.value.chain().focus().setCodeBlock().run()
        break
      case 'ul':
        editor.value.chain().focus().toggleBulletList().run()
        break
      case 'ol':
        editor.value.chain().focus().toggleOrderedList().run()
        break
      case 'quote':
        editor.value.chain().focus().toggleBlockquote().run()
        break
      default:
        break
    }
  }
}

type Action = 'undo' | 'redo'
const commitAction = (action: Action) => {
  if (editor.value) {
    switch (action) {
      case 'undo':
        editor.value.chain().focus().undo().run()
        break
      case 'redo':
        editor.value.chain().focus().redo().run()
        break
      default:
        break
    }
  }
}

type Element = 'hr' | 'br' | 'img'
const addNewElement = async (element: Element) => {
  if (editor.value) {
    switch (element) {
      case 'hr':
        editor.value.chain().focus().setHorizontalRule().run()
        break
      case 'br':
        editor.value.chain().focus().setHardBreak().run()
        break
      case 'img':
        editor.value.chain().focus().setHardBreak().run()
        break
      default:
        break
    }
  }
}

/**
 * Styles that are applied to a subset
 * of the text content of the node
 */
const setInlineStyle = (style: InlineStyle) => {
  if (editor.value) {
    switch (style) {
      case 'bold':
        editor.value.chain().focus().toggleBold().run()
        break
      case 'italic':
        editor.value.chain().focus().toggleItalic().run()
        break
      case 'underline':
        editor.value.chain().focus().toggleUnderline().run()
        break
      case 'strike':
        editor.value.chain().focus().toggleStrike().run()
        break
      case 'code':
        editor.value.chain().focus().toggleCode().run()
        break
      case 'highlight':
        editor.value.chain().focus().toggleHighlight().run()
        break
      default:
        break
    }
  }
}

const setLink = async () => {
  if (!editor.value) return;
  
  const previousUrl = editor.value.getAttributes('link').href
  const url = window.prompt('URL', previousUrl)

  // cancelled
  if (url === null) {
    return
  }

  // empty
  if (url === '') {
    editor.value
      .chain()
      .focus()
      .extendMarkRange('link')
      .unsetLink()
      .run()

    return
  }

  // update link
  editor.value
    .chain()
    .focus()
    .extendMarkRange('link')
    .setLink({ href: url })
    .run()
}
</script>