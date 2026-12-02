@if(config('wysiwyg.enabled', true) && config('wysiwyg.driver', 'quill') === 'quill')
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <style>
        .glaciary-quill-wrapper {
            border-radius: 12px;
            overflow: visible;
            background: rgba(10, 17, 34, 0.78);
            border: 1px solid rgba(147, 197, 253, 0.22);
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .glaciary-quill-wrapper:focus-within {
            background: rgba(14, 23, 45, 0.92);
            border-color: #60a5fa;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.22);
        }

        .glaciary-quill-wrapper .ql-toolbar.ql-snow {
            border: 0;
            border-bottom: 1px solid rgba(147, 197, 253, 0.16);
            border-radius: 12px 12px 0 0;
            background: rgba(15, 25, 48, 0.72);
            padding: 8px 10px;
        }

        .glaciary-quill-wrapper .ql-container.ql-snow {
            border: 0;
            border-radius: 0 0 12px 12px;
            font-family: inherit;
            font-size: 14px;
            color: #f8fafc;
        }

        .glaciary-quill-wrapper .ql-editor {
            min-height: 110px;
            max-height: 240px;
            overflow-y: auto;
            padding: 11px 14px;
            line-height: 1.55;
            color: #f8fafc;
        }

        .glaciary-quill-wrapper .ql-editor.ql-blank::before {
            color: #6e85a8;
            font-style: normal;
            left: 14px;
            right: 14px;
        }

        .glaciary-quill-wrapper .ql-snow .ql-stroke {
            stroke: #cbd5e1;
        }

        .glaciary-quill-wrapper .ql-snow .ql-fill,
        .glaciary-quill-wrapper .ql-snow .ql-stroke.ql-fill {
            fill: #cbd5e1;
        }

        .glaciary-quill-wrapper .ql-snow .ql-picker {
            color: #cbd5e1;
        }

        .glaciary-quill-wrapper .ql-snow button:hover .ql-stroke,
        .glaciary-quill-wrapper .ql-snow button.ql-active .ql-stroke {
            stroke: #60a5fa;
        }

        .glaciary-quill-wrapper .ql-snow button:hover .ql-fill,
        .glaciary-quill-wrapper .ql-snow button.ql-active .ql-fill,
        .glaciary-quill-wrapper .ql-snow button:hover .ql-stroke.ql-fill,
        .glaciary-quill-wrapper .ql-snow button.ql-active .ql-stroke.ql-fill {
            fill: #60a5fa;
        }

        .glaciary-quill-wrapper .ql-snow .ql-editor a {
            color: #60a5fa;
        }

        .glaciary-quill-wrapper .ql-snow .ql-editor blockquote {
            border-left: 3px solid #60a5fa;
            padding-left: 12px;
            color: #cbd5e1;
        }

        .glaciary-quill-wrapper .ql-snow .ql-tooltip {
            background: #0d152a;
            border: 1px solid rgba(147, 197, 253, 0.35);
            color: #e2e8f0;
            box-shadow: 0 10px 26px rgba(2, 6, 18, 0.7);
            border-radius: 10px;
            z-index: 1065;
            max-width: calc(100% - 16px);
        }

        .glaciary-quill-wrapper .ql-snow .ql-tooltip input[type="text"] {
            background: rgba(10, 17, 34, 0.9);
            border: 1px solid rgba(147, 197, 253, 0.3);
            color: #ffffff;
            border-radius: 6px;
        }
    </style>
@endif
<style>
    .loan-catatan-html p {
        margin-bottom: 0.25rem;
    }

    .loan-catatan-html p:last-child,
    .loan-catatan-html ul:last-child,
    .loan-catatan-html ol:last-child,
    .loan-catatan-html blockquote:last-child {
        margin-bottom: 0;
    }

    .loan-catatan-html ul,
    .loan-catatan-html ol {
        padding-left: 1.25rem;
        margin-bottom: 0.25rem;
    }

    .loan-catatan-html a {
        color: #60a5fa;
        text-decoration: underline;
    }

    .loan-catatan-html blockquote {
        border-left: 2px solid rgba(96, 165, 250, 0.6);
        padding-left: 8px;
        margin-bottom: 0.25rem;
    }
</style>
